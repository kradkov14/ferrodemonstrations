<?php namespace Pensoft\FerroDemonstrations\Updates;

use Schema;
use October\Rain\Database\Schema\Blueprint;
use October\Rain\Database\Updates\Migration;

class UpdateDemonstrationTable extends Migration
{
    public function up()
    {
        Schema::table('pensoft_ferrodemonstrations_demonstrations', function (Blueprint $table) {
            if (!Schema::hasColumn('pensoft_ferrodemonstrations_demonstrations', 'country_id')) {
                $table->integer('country_id')->unsigned()->nullable()->index();
            }
        });
    }

    public function down()
    {
        Schema::table('pensoft_ferrodemonstrations_demonstrations', function (Blueprint $table) {
            if (Schema::hasColumn('pensoft_ferrodemonstrations_demonstrations', 'country_id')) {
                $table->dropColumn('country_id');
            }
        });
    }
}


