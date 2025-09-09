<?php namespace Pensoft\FerroDemonstrations\Updates;

use Schema;
use October\Rain\Database\Schema\Blueprint;
use October\Rain\Database\Updates\Migration;

/**
 * CreateDemonstrationsTable Migration
 */
class CreateDemonstrationsTable extends Migration
{
    public function up()
    {
        Schema::create('pensoft_ferrodemonstrations_demonstrations', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name')->nullable();
            $table->text('content')->nullable();
            $table->string('slug')->nullable();
            $table->integer('sort_order')->default(0)->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('pensoft_ferrodemonstrations_demonstrations');
    }
}
