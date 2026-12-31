<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddEndDateToBannersAndAnnouncementsTables extends Migration
{
    private $tables = [ 'banners', 'website_banners', 'pop_announcements' ];

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        foreach ( $this->tables as $name ) {
            Schema::table( $name, function (Blueprint $table) {
                $table->timestamp('end_date')->nullable()->after('publishing_date');
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        foreach ( $this->tables as $name ) {
            Schema::table( $name, function (Blueprint $table) {
                $table->dropColumn('end_date');
            });
        }
    }
}
