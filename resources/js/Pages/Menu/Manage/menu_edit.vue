<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from "@inertiajs/vue3";
import { useForm, Link } from "@inertiajs/vue3";
import Checkbox from '@/LaravelComponents/Checkbox.vue';
import {
  Select,
  SelectContent,
  SelectGroup,
  SelectItem,
  SelectLabel,
  SelectTrigger,
  SelectValue,
} from '@/components/ui/select'
import { Button } from '@/components/ui/button'
import { toast } from '@/components/ui/toast'
import Multiselect from 'vue-multiselect'

const props = defineProps({
  menu_category: {
    type: Object,
    default: null,
  },
  menus: {
    type: Object,
    default: null,
  },
  tixstock_category: {
    type: Object,
    default: null,
  },
  tixstock_map_cat: {
    type: Object,
    default: null,
  },
});

const form = useForm({
  category_name: props.menu_category.category_name,
  parent_id:'',
  parent_id_chk:'',
  sub_menu_name: ''
});

const submit = () => {
  form.parent_id_chk = document.getElementById('parent_id_chk').value;
  form.put(`/menu/${props.menu_category.id}`);
};


</script>
<script>
export default {
  components: { Multiselect,useForm },
 data() {
   return {
     parent_checkbox: false,
     value: this.tixstock_map_cat,
     options: this.tixstock_category,
     form1: useForm({
        menu_category_id: '',
        menu_item_id: '',
        map_id: '',
      })
   };
 },
 methods: {
    update()
    {                    
        document.getElementById('parent_id_chk').value = this.parent_checkbox;
    },
    MapCategorySubmit(menu_category_id,menu_item_id){
        
        this.form1.menu_category_id = menu_category_id;
        this.form1.menu_item_id = menu_item_id;
        this.form1.map_id = this.value[menu_item_id].id;
        this.form1.post('/save-category-mapping');
    },
    
 }
};
</script>
<style scoped> 
.tree{   
    list-style-type: disclosure-closed !important; 
}
.tree ul {
    padding: 0 0 0 6px;
    margin: 9px 0 0 18px;   
}
.tree li::marker {
  color: red;
}
.tree ul li  {
    position: relative;
}

.tree ul > li  {
    padding-bottom: 10px;
}

.tree ul li:before {
    content: '';
    width: 14px;
    position: absolute;    
    left: 0px;
    top: 10px;
}

 </style>
<template>
<link rel="stylesheet" href="https://unpkg.com/vue-multiselect/dist/vue-multiselect.min.css">

    <Head title="Manage Category" />

    <AuthenticatedLayout>
        
        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                 <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Menu</h2>
                    <div class="p-6 text-gray-900">
                        <Link href="/menu"><button class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded my-3">Back To Menu</button></Link>
                        
                        <form @submit.prevent="submit">                            
                            <div class="mb-4">
                                <label 
                                    for="category_name" 
                                    class="inline-block text-gray-700 text-sm font-bold mr-2">
                                    Category Name:</label>
                                <span>{{form.category_name}}</span>
                            </div>
                            <div class="mb-4">   
                            <label 
                                    for="parent" 
                                    class="inline-block text-gray-700 text-sm font-bold mr-2">
                                    Select Parent For Add Menu as Sub Category:</label>
                                <label
                                >
                                <input type="radio" name="radio" :value="true" v-model="parent_checkbox" @change="update" />YES
                                </label>
                                <label
                                >
                                <input
                                    type="radio"
                                    name="radio"
                                    :value="false"
                                    v-model="parent_checkbox"
                                    @change="update"
                                />No
                                </label>
                            </div>
                            <div class="mb-4">  
                            <div v-if="parent_checkbox">
                                <select  class="dropdown" v-model="form.parent_id">
                                    <option  value="">Select Parent</option>
                                    <option v-for="code in menus" :key="code.id" :value="code.id">{{code.name}}</option>
                                </select>                                
                            </div>
                            </div>                            
                            <div class="mb-4">
                            <input type="hidden" id="parent_id_chk" value="false"  />
                            
                                <label 
                                    for="sub_menu_name" 
                                    class="block text-gray-700 text-sm font-bold mb-2">
                                    Sub Menu Name:</label>
                                <input 
                                    type="text" 
                                    class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" 
                                    placeholder="Enter Sub Menu Name" 
                                    id="sub_menu_name"
                                    v-model="form.sub_menu_name" />

                            </div>                          

                            <button type="submit" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded my-3 text-white">
                                Submit
                            </button>

                        </form>

                        <h2 class="font-semibold text-xl text-gray-800 leading-tight">View Menu</h2>

                        <div class="mb-4 mt-2 ml-4">
                            <ul class="tree">
                            <li>{{ form.category_name }}
                                <ul class="tree">
                                    <li v-for="list in props.menus" :key="list.id" class="nav-item dropdown pb-3 sm:pb-4" >
                                    <div class="flex items-center space-x-4 rtl:space-x-reverse">
                                        {{ list.name }}                                    
                                        <form @submit.prevent="MapCategorySubmit(list.menu_category_id,list.id)">
                                            <div class="inline-flex items-center text-base font-semibold text-gray-900 dark:text-white w-full">
                                                <multiselect v-model="value[list.id]" :options="options" placeholder="Select Tixstock Category" label="name"
                                                  track-by="name" :id="list.id" ></multiselect>                                                                                    
                                                <Button type="submit" class="bg-purple-500 hover:bg-purple-700 text-white font-bold py-2 px-4 rounded">Submit</Button>
                                            </div>
                                        </form>
                                    </div>
                                    <ul class="tree" v-if="list.childs.length > 0">
                                        <li v-for="child in list.childs" :key="child.id" class="nav-item dropdown pb-3 sm:pb-4">
                                            <div class="flex items-center space-x-4 rtl:space-x-reverse">
                                                {{ child.name }}                                            
                                                <form @submit.prevent="MapCategorySubmit(child.menu_category_id,child.id)">
                                                    <div class="inline-flex items-center text-base font-semibold text-gray-900 dark:text-white">                                              
                                                        <multiselect v-model="value[child.id]" :options="options" placeholder="Select Tixstock Category" label="name"
                                                                    track-by="name" :id="child.id" ></multiselect>
                                                        <Button type="submit" class="bg-purple-500 hover:bg-purple-700 text-white font-bold py-2 px-4 rounded">Submit</Button>
                                                    </div>
                                                </form>
                                            </div>
                                        </li>
                                    </ul>
                                    </li>
                                </ul>
                            </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
