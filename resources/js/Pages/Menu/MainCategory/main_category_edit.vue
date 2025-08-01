<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from "@inertiajs/vue3";
import { useForm, Link } from "@inertiajs/vue3";

const props = defineProps({
  menu_category: {
    type: Object,
    default: null,
  },
});

const form = useForm({
  category_name: props.menu_category.category_name
});

const submit = () => {
  form.put(`/menu_category/${props.menu_category.id}`);
};
</script>

<template>
    <Head title="Manage Category" />

    <AuthenticatedLayout>
        
        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                 <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Category</h2>
                    <div class="p-6 text-gray-900">
                        <Link href="/menu_category"><button class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded my-3">Back</button></Link>
                        
                        <form @submit.prevent="submit">
                            <div class="mb-4">
                                <label 
                                    for="category_name" 
                                    class="block text-gray-700 text-sm font-bold mb-2">
                                    Category Name:</label>
                                <input 
                                    type="text" 
                                    class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" 
                                    placeholder="Enter Category Name" 
                                    id="category_name"
                                    v-model="form.category_name" />

                            </div>


                            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded my-3 text-white">
                                Submit
                            </button>

                        </form>

                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
