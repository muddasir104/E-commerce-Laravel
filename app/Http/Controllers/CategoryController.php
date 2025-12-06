<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function addCategory(Request $req){
        $category = new Category();

        $category->name = $req->name;
        $category->description = $req->description;

        $category->save();

        return redirect("/get-categories");
    }
}
