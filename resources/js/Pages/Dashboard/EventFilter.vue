<script setup leng='ts'>
    import { Head } from '@inertiajs/vue3';
    import { Card, CardContent} from '@/components/ui/card';
    import { Input } from '@/components/ui/input'
    import {  useForm } from '@inertiajs/vue3';

    const form = useForm({
            search: '',
        });
    

</script>

<template>
    <div class="space-y-1 my-4">
        <div class="">
            <Card>
                <CardContent>
                    <div class="grid gap-2 mt-4  gap-4 md:grid-cols-4 md:gap-2">
                        <Input id="search" type="text" placeholder="Search" v-model="form.search" required />
                    </div>
                </CardContent>
            </Card>
            
        </div>
    </div>
</template>