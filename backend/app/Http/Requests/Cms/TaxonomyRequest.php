<?php
namespace App\Http\Requests\Cms;use Illuminate\Foundation\Http\FormRequest;
class TaxonomyRequest extends FormRequest{public function authorize():bool{return $this->user()?->can('manage-content')??false;}public function rules():array{return['slug'=>['required','alpha_dash','max:120'],'sort_order'=>['required','integer','min:0','max:10000'],'translations.en.name'=>['required','string','max:240'],'translations.fa.name'=>['required','string','max:240'],'translations.ru.name'=>['required','string','max:240']];}}
