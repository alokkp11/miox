<script setup lang="ts">
import { Button } from '@/components/ui/button'
import { Card, CardContent, CardDescription, CardFooter, CardHeader, CardTitle } from '@/components/ui/card'
import { Input } from '@/components/ui/input'
import { Label } from '@/components/ui/label'
import Checkbox from '@/LaravelComponents/Checkbox.vue';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import InputError from '@/LaravelComponents/InputError.vue';
import InputLabel from '@/LaravelComponents/InputLabel.vue';
import PrimaryButton from '@/LaravelComponents/PrimaryButton.vue';
import TextInput from '@/LaravelComponents/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

defineProps({
    canResetPassword: {
        type: Boolean,
    },
    status: {
        type: String,
    },
});

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

const submit = () => {
    form.post('/login', {
        onFinish: () => form.reset('password'),
    });
};
</script>

<template>
    <GuestLayout>
        <Head title="Log in" />
            <form @submit.prevent="submit">
                <Card class="w-full max-w-sm">
                    <CardHeader>
                    <CardTitle class="text-2xl">
                        Login
                    </CardTitle>
                    <CardDescription>
                        Enter your email below to login to your account.
                    </CardDescription>
                    </CardHeader>
                    <CardContent class="grid gap-4">
                    <div class="grid gap-2">
                        <Label for="email">Email</Label>
                        <Input id="email" type="email" placeholder="m@example.com" v-model="form.email" required />
                    </div>
                    <div class="grid gap-2">
                        <Label for="password">Password</Label>
                        <Input id="password" type="password" name="password" v-model="form.password"     required />
                    </div>
                    </CardContent>
                    <CardFooter>
                    <Button class="w-full">
                        Sign in
                    </Button>
                    </CardFooter>
                </Card>
            </form>
    </GuestLayout>
</template>
