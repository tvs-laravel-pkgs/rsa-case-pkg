<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class CasesU9 extends Migration {
	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up() {
		//CRM CASE REMARKS CAN BE LONGER THAN 255 CHARACTERS
		DB::statement('ALTER TABLE `cases` MODIFY `description` TEXT NULL;');
	}

	/**
	 * Reverse the migrations.
	 * NOTE: DESCRIPTIONS LONGER THAN 255 CHARACTERS WILL BE TRUNCATED
	 *
	 * @return void
	 */
	public function down() {
		DB::statement('ALTER TABLE `cases` MODIFY `description` VARCHAR(255) NULL;');
	}
}
