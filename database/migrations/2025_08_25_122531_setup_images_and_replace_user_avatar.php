<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasTable('images')) {
/*             Schema::create('images', function (Blueprint $table) {
                $table->id();
                $table->string('avatar_id')->unique();
                $table->string('name');
                $table->string('path');
                $table->string('type')->default('avatar');
                $table->unsignedSmallInteger('sort_order')->default(0);
                $table->timestamps();
            }); */
            return;
        } else {
            Schema::table('images', function (Blueprint $table) {
                if (!Schema::hasColumn('images', 'avatar_id')) {
                    $table->string('avatar_id')->nullable()->unique()->after('id');
                }
                if (!Schema::hasColumn('images', 'name')) {
                    $table->string('name')->nullable()->after('avatar_id');
                }
                if (!Schema::hasColumn('images', 'path')) {
                    $table->string('path')->nullable()->after('name');
                }
                if (!Schema::hasColumn('images', 'type')) {
                    $table->string('type')->default('')->after('path');
                }
                if (!Schema::hasColumn('images', 'sort_order')) {
                    $table->unsignedSmallInteger('sort_order')->default(0)->after('type');
                }
                if (!Schema::hasColumn('images', 'bild_value')) {
                    $table->string('bild_value')->nullable()->default('avatar');
                }


                $hasCreated = Schema::hasColumn('images', 'created_at');
                $hasUpdated = Schema::hasColumn('images', 'updated_at');
                if (!$hasCreated && !$hasUpdated) {
                    $table->timestamps();
                } elseif (!$hasCreated) {
                    $table->timestamp('created_at')->useCurrent()->after('sort_order');
                } elseif (!$hasUpdated) {
                    $table->timestamp('updated_at')->useCurrent()->after('created_at');
                }
            });
        }

        $avatars = [
            ['avatar_id' => '1', 'name' => 'Red Panda', 'path' => 'images/avatar_icons/Red-Panda.svg', 'type' => 'avatar', 'sort_order' => 1],
            ['avatar_id' => '2', 'name' => 'Gorilla', 'path' => 'images/avatar_icons/Gorilla.svg', 'type' => 'avatar', 'sort_order' => 2],
            ['avatar_id' => '3', 'name' => 'Panda', 'path' => 'images/avatar_icons/Panda.svg', 'type' => 'avatar', 'sort_order' => 3],
            ['avatar_id' => '4', 'name' => 'Lynx', 'path' => 'images/avatar_icons/Lynx.svg', 'type' => 'avatar', 'sort_order' => 4],
            ['avatar_id' => '5', 'name' => 'Manatee', 'path' => 'images/avatar_icons/Manatee.svg', 'type' => 'avatar', 'sort_order' => 5],
            ['avatar_id' => '6', 'name' => 'Turtle', 'path' => 'images/avatar_icons/Turtle.svg', 'type' => 'avatar', 'sort_order' => 6],
            ['avatar_id' => '7', 'name' => 'Frog', 'path' => 'images/avatar_icons/Frog.svg', 'type' => 'avatar', 'sort_order' => 7],
            ['avatar_id' => '8', 'name' => 'Owl', 'path' => 'images/avatar_icons/Owl.svg', 'type' => 'avatar', 'sort_order' => 8],
        ];
        DB::table('images')->upsert($avatars, ['avatar_id'], ['name', 'path', 'type', 'sort_order', 'bild_value']);

        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'avatar_id')) {
                $table->foreignId('avatar_id')
                    ->nullable()
                    ->after('games_won')
                    ->constrained('images')
                    ->nullOnDelete();
            }
        });

        if (Schema::hasColumn('users', 'avatar')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('avatar');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('users', 'avatar_id')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropConstrainedForeignId('avatar_id');
            });
        }

        if (Schema::hasColumn('users', 'avatar')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('avatar')->nullable();
            });
        }
    }
};
