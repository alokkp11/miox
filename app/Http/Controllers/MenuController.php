<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\MenuCategory;
use App\Models\Menu;
use App\Models\TixstockEventCategory;
use App\Models\MapTixstockCategory;

class MenuController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */ 
    public function index()
    {
        $menu_category = MenuCategory::all();
        return Inertia::render('Menu/Manage/menu_dashboard', ['menu_category' => $menu_category]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $menu_category = MenuCategory::where('id',$id)->first();
        $menus = Menu::with(['childs'])->where('menu_category_id',$id)->where('parent_id',0)->get();
        $tixstock_category = TixstockEventCategory::select('id','name')->get()->toArray();
        //$tixstock_map_cat = MapTixstockCategory::with(['menu'])->get()->pluck('tixstock_event_category_id','menu_id')->toArray();
        $tixstock_map_cat = [];
        $get_tixstock_map_cat = MapTixstockCategory::with(['menu'])->where('menu_category_id',$id)->get();
        if(!is_null($get_tixstock_map_cat)){
            foreach($get_tixstock_map_cat as $data){
                $tixstock_map_cat[$data->menu_id] = array('id'=>$data->tixstock_event_category_id,'name'=>$data->menu->name);
            }
        }
        return Inertia::render('Menu/Manage/menu_edit', ['menu_category' => $menu_category,'menus'=>$menus,'tixstock_category'=>$tixstock_category,'tixstock_map_cat'=>$tixstock_map_cat]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {        
        $send_data = array();
        $parent_id = 0;
        $get_parent_id = $request->get('parent_id');
        $parent_id_chk = $request->get('parent_id_chk');
        if($parent_id_chk == 'true'){
            $parent_id = $get_parent_id;
        }
        $send_data['name'] = $request->get('sub_menu_name');
        $send_data['menu_category_id'] = $id;
        $send_data['parent_id'] = $parent_id;
        
        $data = new Menu($send_data);
        $data->save();
        return redirect()->route('menu.edit',[$id]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        MenuCategory::find($id)->delete();
        return redirect()->route('main_category.index');
    }

    public function saveCategoryMapping(Request $request)
    {
        $find_data = MapTixstockCategory::where('menu_id',$request->menu_item_id)->where('menu_category_id',$request->menu_category_id)->where('tixstock_event_category_id',$request->map_id)->first();
        $send_data = array();
        $send_data['menu_id'] = $request->menu_item_id;
        $send_data['menu_category_id'] = $request->menu_category_id;
        $send_data['tixstock_event_category_id'] = $request->map_id;

        if(is_null($find_data)){
            $data = new MapTixstockCategory($send_data);
            $data->save();        
        }
        else{
            $find_data->update($send_data);
        }
        return redirect()->route('menu.edit',[$request->menu_category_id]);
    }
}
