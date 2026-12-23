<?php
namespace App\Http\Controllers\Cms;
use App\Models\Cms\Partner;
class PartnerController extends LocalizedEntityController { protected string $model = Partner::class; protected array $extraFields=['website']; }
