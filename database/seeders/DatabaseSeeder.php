<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Str;
class DatabaseSeeder extends Seeder
{
 public function run(): void
 {
  $cats=[];
  foreach(['Notebooks & Journals','Pens & Pencils','Art Supplies','Office Essentials','School Accessories'] as $name) {
   $slug=Str::slug($name); $cats[$name]=Category::firstOrCreate(['slug'=>$slug],['name'=>$name]);
  }
  $items=[
   ['Classic Kraft Notebook','Notebooks & Journals',185,45,'Minimal kraft-cover notebook for everyday notes.'],
   ['Pastel Grid Journal','Notebooks & Journals',320,28,'A soft pastel journal with a clean grid layout.'],
   ['A5 Daily Planner','Notebooks & Journals',390,22,'Plan your day with a simple, focused layout.'],
   ['Black Gel Pen Set','Pens & Pencils',150,60,'Smooth-writing black gel pens in a set of five.'],
   ['Pastel Highlighter Pack','Pens & Pencils',260,35,'Five soft-colour highlighters for study notes.'],
   ['Mechanical Pencil 0.5mm','Pens & Pencils',120,40,'Comfortable mechanical pencil for precise writing.'],
   ['Watercolour Set 12 Colours','Art Supplies',450,18,'A compact watercolour set for creative projects.'],
   ['Sketchbook A4','Art Supplies',280,25,'Thick pages suitable for pencil and ink sketches.'],
   ['Brush Pen Duo','Art Supplies',210,30,'Flexible brush tips for lettering and illustration.'],
   ['Desk Organizer','Office Essentials',520,15,'Keep your desk tidy with a compact organizer.'],
   ['Sticky Notes Bundle','Office Essentials',175,50,'Colourful sticky notes for reminders and planning.'],
   ['Mini Stapler Set','Office Essentials',230,20,'Compact stapler with staples included.'],
   ['Geometry Box','School Accessories',340,24,'Essential geometry tools in a durable case.'],
   ['Pencil Pouch','School Accessories',190,32,'A lightweight transparent pouch for stationery.'],
   ['Study Flash Cards','School Accessories',160,40,'Reusable blank cards for revision and practice.']
  ];
  foreach($items as [$name,$cat,$price,$stock,$desc]) {
   Product::firstOrCreate(['slug'=>Str::slug($name)],[
    'category_id'=>$cats[$cat]->id,'name'=>$name,'description'=>$desc,'price'=>$price,'stock'=>$stock,
    'image'=>null,'is_featured'=>in_array($name,['Classic Kraft Notebook','Pastel Grid Journal','Watercolour Set 12 Colours'])
   ]);
  }
  User::firstOrCreate(['email'=>'admin@stationaryhub.local'],[
   'name'=>'Store Administrator','password'=>'password','role'=>'admin'
  ]);
 }
}
