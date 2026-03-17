<script setup lang="ts">
import { Form, Head } from '@inertiajs/vue3';
import InputError from '@/components/InputError.vue';
import PasswordInput from '@/components/PasswordInput.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import { store } from '@/routes/login';

defineProps<{
    status?: string;
    canResetPassword: boolean;
    canRegister: boolean;
}>();
</script>

<template>
    <Head title="Log in" />

    <div
        class="flex min-h-svh items-center justify-center bg-gray-100 p-4"
    >
        <div
            class="w-full max-w-sm rounded-2xl bg-white px-8 py-10 shadow-sm"
        >
            <!-- Title -->
            <div class="mb-6">
                <h1 class="mb-1 text-2xl font-bold">
                    <span class="text-black">Leave</span><span
                        class="text-blue-500"
                        >Hub</span
                    >
                </h1>
                <p class="text-sm font-medium text-blue-500">
                    Leave Request Management System
                </p>
            </div>

            <!-- Status -->
            <div
                v-if="status"
                class="mb-4 rounded-lg bg-green-50 px-4 py-3 text-sm text-green-700"
            >
                {{ status }}
            </div>

            <Form
                v-bind="store.form()"
                :reset-on-success="['password']"
                v-slot="{ errors, processing }"
                class="flex flex-col gap-4"
            >
                <!-- Email -->
                <div class="grid gap-1.5">
                    <Label
                        for="email"
                        class="text-sm font-semibold text-gray-800"
                    >
                        Email
                    </Label>
                    <Input
                        id="email"
                        type="email"
                        name="email"
                        required
                        autofocus
                        :tabindex="1"
                        autocomplete="email"
                        placeholder="email@example.com"
                        class="h-11 rounded-xl border-gray-200 !bg-white text-gray-900 shadow-sm"
                    />
                    <InputError :message="errors.email" />
                </div>

                <!-- Password -->
                <div class="grid gap-1.5">
                    <Label
                        for="password"
                        class="text-sm font-semibold text-gray-800"
                    >
                        Password
                    </Label>
                    <PasswordInput
                        id="password"
                        name="password"
                        required
                        :tabindex="2"
                        autocomplete="current-password"
                        placeholder="••••••••"
                        class="h-11 rounded-xl border-gray-200 !bg-white text-gray-900 shadow-sm"
                    />
                    <InputError :message="errors.password" />
                </div>

                <!-- Submit -->
                <Button
                    type="submit"
                    class="mt-2 h-10 w-full bg-blue-500 text-sm font-semibold hover:bg-blue-600 focus-visible:ring-blue-400"
                    :tabindex="3"
                    :disabled="processing"
                >
                    <Spinner v-if="processing" class="mr-2 size-4" />
                    {{ processing ? 'Loading...' : 'Login' }}
                </Button>

                <!-- Footer -->
                <p class="mt-1 text-center text-xs text-gray-400">
                    Sanctum PAT · No register endpoint
                </p>
            </Form>
        </div>
    </div>
</template>
