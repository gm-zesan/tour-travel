<?php

namespace App\Http\Controllers;

use App\Models\Theme;
use App\Models\ThemeColorSet;
use App\Models\ThemePreview;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ThemeController extends Controller
{

    public function __construct()
    {
        $this->middleware('permission:theme-list|theme-create|theme-edit|theme-delete', ['only' => ['index']]);
        $this->middleware('permission:theme-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:theme-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:theme-delete', ['only' => ['delete']]);
    }


    public function index()
    {
        $themes = Theme::get()->all();
        $themePreviews = ThemePreview::get()->all();
        return view('admin.themes.index',['themes' => $themes, 'themePreviews' => $themePreviews]);
    }




    public function create()
    {
        return view('admin.themes.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required | unique:themes',
        ],[
            'name.required' => 'The name field is required.',
            'name.unique' => 'The name has already been taken.',
        ]);
        $data = $request->all();

        if($data['cover_image_data'] != "") {
            $image = $request->file('image');
            $destinationPath = 'upload/theme/';
            $imageValue = $destinationPath . date('YmdHis') . "." . $image->getClientOriginalExtension();
            $image->move($destinationPath, $imageValue);
            $data['image'] = $imageValue;
        }

        $previousTheme = Theme::where('status',1)->first();
        if($previousTheme == null){
            $data['status'] = 1;
        }else{
            $data['status'] = 0;
        }

        Theme::create($data);


        if(isset($data['documents']) && $data['documents'] != null && is_array($data['documents'])){
            $documents = $data['documents'];
            $destinationPath = 'upload/theme/previews/';
            
            foreach($documents as $document){
                $documentValue = $destinationPath . rand(10000, 99999) . date('YmdHis') . "." . $document->getClientOriginalExtension();
                $document->move($destinationPath, $documentValue);
                $themePreviews = new ThemePreview();
                $themePreviews->theme_id = Theme::latest()->first()->id;
                $themePreviews->image = $documentValue;
                $themePreviews->save();
            }
        }
        return redirect()->route('theme')->with('success','Theme created successfully.');
    }

    public function edit($id)
    {
        $themePreviews = ThemePreview::where('theme_id',$id)->get()->all();
        $themeColorSets = ThemeColorSet::get()->all();
        return view('admin.themes.edit',[
            'theme' => Theme::find($id),
            'themePreviews' => $themePreviews,
            'themeColorSets' => $themeColorSets
        ]);
    }

    public function update(Request $request, $id){
        $request->validate([
            'name' => 'required | unique:themes,name,'.$id,
        ],[
            'name.required' => 'The name field is required.',
            'name.unique' => 'The name has already been taken.',
        ]);
        $data = $request->all();

        $old_data = Theme::find($id);
        
        if($data['cover_image_data'] != "") {
            $image = $request->file('image');
            $destinationPath = 'upload/theme/';
            $imageValue = $destinationPath . date('YmdHis') . "." . $image->getClientOriginalExtension();
            $image->move($destinationPath, $imageValue);
            $data['image'] = $imageValue;
            if($old_data->image != ""){
                if(file_exists($old_data->image)){
                    unlink($old_data->image);
                }
            }
            
        }
        Theme::find($id)->update($data);

        if(isset($data['documents']) && $data['documents'] != null && is_array($data['documents'])){
            $documents = $data['documents'];
            $destinationPath = 'upload/theme/previews/';

            $oldImages = $old_data->previews;
            foreach($oldImages as $oldImage){
                $oldImage->delete();
                if(file_exists($oldImage->image)){
                    unlink($oldImage->image);
                }
            }
            
            foreach($documents as $document){
                $documentValue = $destinationPath . rand(10000, 99999) . date('YmdHis') . "." . $document->getClientOriginalExtension();
                $document->move($destinationPath, $documentValue);
                $themePreviews = new ThemePreview();
                $themePreviews->theme_id = $id;
                $themePreviews->image = $documentValue;
                $themePreviews->save();
            }
        }

        return redirect()->route('theme')->with('success','Theme updated successfully.');
    }

    public function delete($id)
    {
        $theme = Theme::find($id);
        if($theme->image != ""){
            if(file_exists($theme->image)){
                unlink($theme->image);
            }
        }

        $themePreviews = ThemePreview::where('theme_id',$id)->get()->all();
        foreach($themePreviews as $themePreview){
            if($themePreview->image != ""){
                if(file_exists($themePreview->image)){
                    unlink($themePreview->image);
                }
            }
            $themePreview->delete();
        }

        $theme->delete();
        return redirect()->route('theme')->with('success','Theme deleted successfully.');
    }


    
    public function ThemePreview($themeId){
        $themePreviews = ThemePreview::where('theme_id',$themeId)->get()->all();
        return response()->json([
            'themePreviews' => $themePreviews
        ]);
    }




    public function activate($id)
    {
        $previousTheme = Theme::where('status',1)->first();
        $activateTheme = Theme::find($id);

        if ($activateTheme != null && $previousTheme != null) {
            $previousTheme->status = 0;
            $previousTheme->save();
            $activateTheme->status = 1;
            $activateTheme->save();
        } else if ($activateTheme != null && $previousTheme == null) {
            $activateTheme->status = 1;
            $activateTheme->save();
        } else {
            return redirect()->route('theme')->with('error', 'Theme not found.');
        }
        return redirect()->route('theme')->with('success', 'Theme activated successfully.');

    }
}
