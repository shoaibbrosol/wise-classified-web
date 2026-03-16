<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\BaseController;
use App\Models\PostAddLookup;
use Illuminate\Http\Request;
use DB;
use function Carbon\toString;


class PostAddLookupController extends  BaseController
{
    public function getFields(Request $request){
        $year = $request->year;
        $make = $request->make;
        $model = $request->model;
        $variant = $request->variant;
        $data = [
            'category_id'=>null,
            'year'=>[],
            'makes'=>[],
            'models'=>[],
            'variants'=>[],
            'fields'=>null
        ];
        if(!$year&&!$make&&!$model&&!$variant){
            $data['year'] = PostAddLookup::orderBy('year','desc')->select('year')->distinct()->whereNotNull('year')
                ->pluck('year');
        }
        if($year&&!$make&&!$model&&!$variant){
            $data['year'] = PostAddLookup::orderBy('year','desc')->select('year')->distinct()->whereNotNull('year')
                ->pluck('year');
            $data['makes'] = PostAddLookup::select('make')->distinct()->whereNotNull('make')
                ->where('year','=',$year)
                ->orderByRaw('ISNULL(sort_by), sort_by')
                ->pluck('make');
        }
        if ($year&&$make&&!$model&&!$variant){
            $data['year'] = PostAddLookup::orderBy('year','desc')->select('year')->distinct()->whereNotNull('year')
                ->pluck('year');
            $data['makes'] = PostAddLookup::select('make')->distinct()->whereNotNull('make')
                ->where('year','=',$year)
                ->orderByRaw('ISNULL(sort_by), sort_by')
                ->pluck('make');
            $data['models'] = PostAddLookup::select('model')->distinct()->whereNotNull('model')
                ->where('make','=',$make)
                ->where('year','=',$year)
                ->pluck('model');
        }
        if($year&&$make&&$model&&!$variant){
            $data['year'] = PostAddLookup::orderBy('year','desc')->select('year')->distinct()->whereNotNull('year')
                ->pluck('year');
            $data['makes'] = PostAddLookup::select('make')->distinct()->whereNotNull('make')
                ->where('year','=',$year)
                ->orderByRaw('ISNULL(sort_by), sort_by')
                ->pluck('make');
            $data['models'] = PostAddLookup::select('model')->distinct()->whereNotNull('model')
                ->where('make','=',$make)
                ->where('year','=',$year)
                ->pluck('model');
            $data['variants'] = PostAddLookup::select('variant')->distinct()->whereNotNull('variant')
                ->where('make','=',$make)
                ->where('model','=',$model)
                ->where('year','=',$year)
                ->pluck('variant');
        }

        if($year&&$make&&$model&&$variant){
            $data['fields'] = PostAddLookup::where('make','=',$make)
                ->where('model','=',$model)
                ->where('variant','=',$variant)
                ->where('year','=',$year)
                ->first();
        }
        if (isset($data['fields'])) {
            // Match category where the English translation matches
            $category = $this->getDeepestChildCategory($data['fields']->category,null);
            if(!$category){
                return response()
                    ->json([
                        'message'=>'Didnt find category',
                        'status' => 'success',
                        'data' => []
                    ], 200);
            }
            unset($data['fields']->id);
            unset($data['fields']->category);
            //default values
            if (isset($data['fields']->mileage)) {
                unset($data['fields']->mileage);
            }
            $data['fields']->mileage = '0';
            $data['fields']->registration_year = '2025';
            $data['fields']->province = 'punjab';
            $data['fields']->assembly = 'local';
            $data['fields']->seller_type = 'individuals';
            $data['fields']->condition = 'used';
            $data['fields']->price = '0';

            $data['category_id']=str($category->id);
            $data['parent_id']=str($category->parent_id);
            $data['category_type']='classified';

        }

        return response()->json([
            'status' => 'success',
            'data' => $data
        ], 200);

    }
    public function getDeepestChildCategory($name,$category)
    {
        if($name!=null&$category==null){
            $tempCategory=DB::table('categories')
                ->whereRaw("JSON_UNQUOTE(JSON_EXTRACT(name, '$.en')) = ?", [$name])
                ->where('active','=',1)
                ->select('id', 'parent_id')
                ->first();
            return $this->getDeepestChildCategory(null,$tempCategory) ;
        }
        if (!$category) {
            return null;
        }

        // Find first child of this category
        $child = DB::table('categories')
            ->where('parent_id', $category->id)
            ->select('id', 'parent_id')
            ->where('active','=',1)
            ->first();

        // If child exists, recurse into it
        if ($child) {
            return $this->getDeepestChildCategory(null,$child);
        }

        // If no child, return this category as the deepest
        return $category;
    }


}
