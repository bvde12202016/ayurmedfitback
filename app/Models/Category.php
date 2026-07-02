<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable=['title','slug','show','show_home','featured_home','summary','photo','icon','header_photo','status','sort_id','is_parent','parent_id','added_by'];

    public function parent_info(){
        return $this->hasOne('App\Models\Category','id','parent_id');
    }
    public static function getAllCategory(){
        return  Category::orderBy('id','DESC')->with('parent_info')->paginate(10);
    }

    public static function shiftChild($cat_id){
        return Category::whereIn('id',$cat_id)->update(['is_parent'=>1]);
    }
    public static function getChildByParentID($id){
        return Category::where('parent_id',$id)->orderBy('id','ASC')->pluck('title','id');
    }

    public function child_cat(){
        return $this->hasMany(\App\Models\Category::class,'parent_id','id')->where('status','active');
    }
    public static function getAllParentWithChild(){
        return Category::with('child_cat')->where('is_parent',1)->where('status','active')->orderBy('sort_id','DESC')->get();
    }
	
	public function child_cat_formenu(){
        return $this->hasMany(\App\Models\Category::class,'parent_id','id')->where('status','active');
    }
    public static function getAllParentWithChild_formenu(){
        $raw_category =  Category::where('is_parent',1)->where('show',1)->where('status','active')->orderBy('sort_id','DESC')->skip(0)->take(3)->get();
		$categories = array();
		foreach($raw_category as $key=>$category){
			$categories[$key] = $category;
			
			if($category->header_photo!=null || $category->header_photo!=""){
				$categories[$key]['child_cat'] = Category::where('parent_id',$category->id)->where('show',1)->where('status','active')->orderBy('sort_id','DESC')->skip(0)->take(33)->get();
			}else{
				$categories[$key]['child_cat'] = Category::where('parent_id',$category->id)->where('show',1)->where('status','active')->orderBy('sort_id','DESC')->skip(0)->take(44)->get();
			}
		}
		return $categories;
    }
	
	
    public function products(){
        return $this->hasMany(Product::class,'cat_id','id')->where('status','active');
    }
    public function sub_products(){
        return $this->hasMany('App\Models\Product','child_cat_id','id')->where('status','active');
    }
    public static function getProductByCat($slug){
        // dd($slug);
        return Category::with('products')->with('child_cat')->where('slug',$slug)->first();
        // return Product::where('cat_id',$id)->where('child_cat_id',null)->paginate(10);
    }
    public static function getProductBySubCat($slug){
        // return $slug;
        return Category::with('sub_products')->where('slug',$slug)->first();
    }
    public static function countActiveCategory(){
        $data=Category::where('status','active')->count();
        if($data){
            return $data;
        }
        return 0;
    }
}
