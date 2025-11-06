<?php 
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ClassRoom;
use App\Models\Student;

class SchoolDemoSeeder extends Seeder {
  public function run(): void {
    $c = ClassRoom::create(['name' => 'الصف الخامس أ', 'capacity' => 30]);
    Student::create(['name'=>'علي محمد', 'parent_phone'=>'+9627xxxxxxx', 'class_room_id'=>$c->id]);
    Student::create(['name'=>'سارة خالد', 'parent_phone'=>'+9627yyyyyyy', 'class_room_id'=>$c->id]);
  }
}