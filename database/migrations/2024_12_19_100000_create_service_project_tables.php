<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. organizations
        Schema::create('organizations', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('timezone')->default('UTC');
            $table->string('currency')->default('USD');
            $table->string('status')->default('active');
            $table->timestamps();
        });

        // 2. accounts (customers)
        Schema::create('accounts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organization_id')->constrained('organizations')->onDelete('cascade');
            $table->string('name');
            $table->enum('type', ['individual', 'company'])->default('individual');
            $table->string('status')->default('active');
            $table->timestamps();
        });

        // 3. locations (hierarchical)
        Schema::create('locations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organization_id')->constrained('organizations')->onDelete('cascade');
            $table->string('name');
            $table->string('type'); // building | apartment | flat | street
            $table->foreignId('parent_id')->nullable()->constrained('locations')->onDelete('cascade');
            $table->timestamps();
        });

        // 4. account_locations
        Schema::create('account_locations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('account_id')->constrained('accounts')->onDelete('cascade');
            $table->foreignId('location_id')->constrained('locations')->onDelete('cascade');
        });

        // 5. units (GLOBAL)
        Schema::create('units', function (Blueprint $table) {
            $table->id();
            $table->string('code'); // minute | hour | day | month | gb | visit
            $table->string('category'); // time | quantity | data
        });

        // 6. services
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organization_id')->constrained('organizations')->onDelete('cascade');
            $table->string('name');
            $table->enum('billing_model', ['subscription', 'usage', 'hybrid']);
            $table->foreignId('default_unit_id')->constrained('units');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // 7. plans (pricing)
        Schema::create('plans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_id')->constrained('services')->onDelete('cascade');
            $table->string('name');
            $table->string('pricing_type'); // flat | per_unit | tiered
            $table->decimal('rate', 15, 2);
            $table->foreignId('unit_id')->constrained('units');
            $table->string('billing_cycle'); // hour | day | week | month | year
            $table->string('proration_rule')->default('none'); // none | calendar | usage_based
            $table->integer('min_quantity')->nullable();
            $table->integer('max_quantity')->nullable();
            $table->timestamps();
        });

        // 8. subscriptions
        Schema::create('subscriptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('account_id')->constrained('accounts')->onDelete('cascade');
            $table->foreignId('location_id')->constrained('locations')->onDelete('cascade');
            $table->foreignId('plan_id')->constrained('plans')->onDelete('cascade');
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->string('status')->default('active'); // active | paused | cancelled
            $table->timestamps();
        });

        // 9. usages (time-agnostic)
        Schema::create('usages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('account_id')->constrained('accounts')->onDelete('cascade');
            $table->foreignId('location_id')->constrained('locations')->onDelete('cascade');
            $table->foreignId('service_id')->constrained('services')->onDelete('cascade');
            $table->decimal('quantity', 15, 4);
            $table->foreignId('unit_id')->constrained('units');
            $table->dateTime('usage_start');
            $table->dateTime('usage_end');
            $table->string('source')->default('manual'); // manual | device | system
            $table->timestamp('created_at')->useCurrent();
        });

        // 10. service_rules (exceptions / rules engine)
        Schema::create('service_rules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_id')->constrained('services')->onDelete('cascade');
            $table->string('scope_type'); // global | account | location
            $table->unsignedBigInteger('scope_id')->nullable();
            $table->string('rule_type'); // skip | surcharge | discount | blackout
            $table->date('rule_date');
            $table->string('value')->nullable();
            $table->string('reason');
            $table->timestamp('created_at')->useCurrent();
        });

        // 11. discounts
        Schema::create('discounts', function (Blueprint $table) {
            $table->id();
            $table->string('type'); // flat | percentage
            $table->decimal('value', 15, 2);
            $table->string('scope'); // bill | service | plan
            $table->unsignedBigInteger('reference_id');
            $table->date('valid_from');
            $table->date('valid_to');
            $table->timestamp('created_at')->useCurrent();
        });

        // 12. taxes
        Schema::create('taxes', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->decimal('rate', 8, 4);
            $table->string('applies_to'); // bill | service
            $table->foreignId('service_id')->nullable()->constrained('services')->onDelete('set null');
            $table->timestamp('created_at')->useCurrent();
        });

        // 13. billing_runs
        Schema::create('billing_runs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organization_id')->constrained('organizations')->onDelete('cascade');
            $table->date('start_date');
            $table->date('end_date');
            $table->string('status')->default('pending'); // pending | processing | completed
            $table->timestamp('created_at')->useCurrent();
        });

        // 14. bills (invoices)
        Schema::create('bills', function (Blueprint $table) {
            $table->id();
            $table->foreignId('billing_run_id')->constrained('billing_runs')->onDelete('cascade');
            $table->foreignId('account_id')->constrained('accounts')->onDelete('cascade');
            $table->decimal('subtotal', 15, 2);
            $table->decimal('discount_total', 15, 2);
            $table->decimal('tax_total', 15, 2);
            $table->decimal('grand_total', 15, 2);
            $table->string('status')->default('unpaid'); // unpaid | paid | cancelled
            $table->timestamp('created_at')->useCurrent();
        });

        // 15. charges (invoice line items)
        Schema::create('charges', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bill_id')->constrained('bills')->onDelete('cascade');
            $table->string('description');
            $table->decimal('quantity', 15, 4);
            $table->foreignId('unit_id')->constrained('units');
            $table->decimal('rate', 15, 2);
            $table->decimal('amount', 15, 2); // + / -
            $table->string('source_type'); // service | usage | discount | tax | adjustment
            $table->unsignedBigInteger('source_id');
        });

        // 16. ledger_entries (accounting)
        Schema::create('ledger_entries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('account_id')->constrained('accounts')->onDelete('cascade');
            $table->decimal('amount', 15, 2);
            $table->enum('entry_type', ['debit', 'credit']);
            $table->string('account_code'); // AR | Revenue | Tax | Discount
            $table->string('reference_type');
            $table->unsignedBigInteger('reference_id');
            $table->timestamp('created_at')->useCurrent();
        });

        // 17. payments
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('account_id')->constrained('accounts')->onDelete('cascade');
            $table->decimal('amount', 15, 2);
            $table->string('mode'); // cash | upi | card | bank
            $table->dateTime('received_at');
            $table->timestamp('created_at')->useCurrent();
        });

        // 18. adjustments
        Schema::create('adjustments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('account_id')->constrained('accounts')->onDelete('cascade');
            $table->decimal('amount', 15, 2);
            $table->string('reason');
            $table->timestamp('created_at')->useCurrent();
        });

        // 19. notifications
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('account_id')->constrained('accounts')->onDelete('cascade');
            $table->string('channel'); // sms | email | whatsapp
            $table->text('message');
            $table->string('status');
            $table->timestamp('created_at')->useCurrent();
        });

        // 20. audit_logs
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('action');
            $table->string('entity');
            $table->unsignedBigInteger('entity_id');
            $table->timestamp('created_at')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
        Schema::dropIfExists('notifications');
        Schema::dropIfExists('adjustments');
        Schema::dropIfExists('payments');
        Schema::dropIfExists('ledger_entries');
        Schema::dropIfExists('charges');
        Schema::dropIfExists('bills');
        Schema::dropIfExists('billing_runs');
        Schema::dropIfExists('taxes');
        Schema::dropIfExists('discounts');
        Schema::dropIfExists('service_rules');
        Schema::dropIfExists('usages');
        Schema::dropIfExists('subscriptions');
        Schema::dropIfExists('plans');
        Schema::dropIfExists('services');
        Schema::dropIfExists('units');
        Schema::dropIfExists('account_locations');
        Schema::dropIfExists('locations');
        Schema::dropIfExists('accounts');
        Schema::dropIfExists('organizations');
    }
};
