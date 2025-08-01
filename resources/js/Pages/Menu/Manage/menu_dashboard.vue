<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

defineProps({
  menu_category: {
    type: Array,
    default: () => [],
  },
});

const form = useForm({});
</script>

<template>
    <Head title="Main Menu Category" />

    <AuthenticatedLayout>
        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">Manage Main Menu</h2>
                    <div class="p-6 text-gray-900">
                        <table class="table-auto w-full">
                            <thead>
                              <tr>
                                <th class="border px-4 py-2">ID</th>
                                <th class="border px-4 py-2">Title</th>
                                <th class="border px-4 py-2" width="250px">Action</th>
                              </tr>
                              </thead>
                              <tbody>
                                <tr v-for="category in menu_category" :key="category.id">
                                  <td class="border px-4 py-2">{{ category.id }}</td>
                                  <td class="border px-4 py-2">{{ category.category_name }}</td>
                                  <td class="border px-4 py-2">
                                    <Link :href="`/menu/${category.id}/edit`"><button class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Edit</button></Link>                                    
                                  </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
