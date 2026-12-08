<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Services the company offers, shown as photo cards on the home page.
 * Starts with the six services the site launched with; photos are added in
 * Admin > Services.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('services', function (Blueprint $table): void {
            $table->id();
            $table->string('name', 100);
            $table->string('description', 300)->nullable();
            $table->string('image_path')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['is_active', 'sort_order']);
        });

        $now = now();

        DB::table('services')->insert(array_map(
            static fn (array $service, int $index): array => [
                'name' => $service[0],
                'description' => $service[1],
                'is_active' => true,
                'sort_order' => ($index + 1) * 10,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            self::DEFAULTS,
            array_keys(self::DEFAULTS),
        ));
    }

    public function down(): void
    {
        Schema::dropIfExists('services');
    }

    private const DEFAULTS = [
        ['All Type Hydro Testing With Swabbing', 'Hydrostatic testing of pipelines with swabbing to clean the line and remove water after the test.'],
        ['Pigging Services', 'Cleaning, gauging and dewatering runs with the right pig for every line size and condition.'],
        ['Vacuum Drying Services', 'Drying pipelines under vacuum to remove remaining moisture before they go into service.'],
        ['N2 Purging & Commissioning Services', 'Nitrogen purging and inerting to make pipelines safe and ready for commissioning.'],
        ['Pneumatic Testing', 'Pressure testing with air or nitrogen where water cannot be used in the line.'],
        ['Leak Testing', 'Finding and confirming leaks in pipelines and joints before commissioning.'],
    ];
};
