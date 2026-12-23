<?php
namespace App\Http\Controllers\Cms;use App\Models\Cms\NewsCategory;class NewsCategoryController extends TaxonomyController{protected string $model=NewsCategory::class;protected string $childRelation='articles';}
