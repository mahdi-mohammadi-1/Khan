<?php
namespace App\Http\Controllers\Cms;use App\Models\Cms\ProjectType;class ProjectTypeController extends TaxonomyController{protected string $model=ProjectType::class;protected string $childRelation='projects';}
