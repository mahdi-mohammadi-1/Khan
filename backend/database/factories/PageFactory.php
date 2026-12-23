<?php
namespace Database\Factories;use Illuminate\Database\Eloquent\Factories\Factory;
class PageFactory extends Factory{public function definition():array{return['key'=>fake()->unique()->slug(1),'slug'=>fake()->unique()->slug(1),'title'=>['en'=>'Page','fa'=>'صفحه','ru'=>'Страница'],'content'=>['en'=>'Text','fa'=>'متن','ru'=>'Текст'],'status'=>'draft','sort_order'=>0];}}
