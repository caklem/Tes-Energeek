<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import { Users, UserPlus, Key, Trash2, UserCheck } from 'lucide-vue-next';
import { ref } from 'vue';
import AppLayout from '@/layouts/AppLayout.vue';

interface User {
    id: number;
    name: string;
    email: string;
    created_at: string;
    annual_leave: string;
    sick_leave: string;
}

interface Stats {
    total_users: number;
    available_slots: number;
    slot_status: string;
}

const props = defineProps<{
    users: User[];
    stats: Stats;
}>();

// Modal states
const showAddModal = ref(false);
const showPasswordModal = ref(false);
const selectedUser = ref<User | null>(null);

// Form data
const addForm = ref({
    name: '',
    email: '',
    password: '',
});

const passwordForm = ref({
    password: '',
    password_confirmation: '',
});

const resetAddForm = () => {
    addForm.value = {
        name: '',
        email: '',
        password: '',
    };
};

const resetPasswordForm = () => {
    passwordForm.value = {
        password: '',
        password_confirmation: '',
    };
};

const openAddModal = () => {
    resetAddForm();
    showAddModal.value = true;
};

const openPasswordModal = (user: User) => {
    selectedUser.value = user;
    resetPasswordForm();
    showPasswordModal.value = true;
};

const submitAddUser = () => {
    router.post('/users', addForm.value, {
        onSuccess: (response) => {
            showAddModal.value = false;
            resetAddForm();
        },
        onError: (errors) => {
            console.log('Error adding user:', errors);
        },
    });
};

const submitUpdatePassword = () => {
    if (!selectedUser.value) return;

    router.put(`/users/${selectedUser.value.id}/password`, passwordForm.value, {
        onSuccess: () => {
            showPasswordModal.value = false;
            resetPasswordForm();
            selectedUser.value = null;
        },
    });
};

const deleteUser = (user: User) => {
    if (confirm(`Yakin ingin menghapus user ${user.name}?`)) {
        router.delete(`/users/${user.id}`);
    }
};
</script>

<template>
    <Head title="Kelola User" />

    <AppLayout>
        <div class="flex-1 space-y-6 p-6 bg-white">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-xl font-semibold text-gray-800">Kelola User</h2>
                    <p class="mt-1 text-sm text-gray-500">Buat dan kelola akun user. Maksimal 2 user</p>
                </div>
                <button
                    @click="openAddModal"
                    :disabled="stats.total_users >= 2"
                    class="flex items-center rounded-lg bg-blue-500 px-4 py-2 text-sm font-semibold text-white transition-colors hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50"
                    type="button"
                >
                    <UserPlus class="mr-2 h-4 w-4" />
                    Tambah User ({{ stats.total_users }}/2)
                </button>
            </div>

            <!-- Stats Cards -->
            <div class="grid gap-4 md:grid-cols-2">
                <div class="overflow-hidden rounded-xl border border-gray-100 bg-white shadow-sm">
                    <div class="flex items-center justify-between px-5 py-4">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">Total User</p>
                            <p class="mt-1 text-2xl font-bold text-gray-800">{{ stats.total_users }}</p>
                        </div>
                        <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-blue-50">
                            <Users class="h-6 w-6 text-blue-500" />
                        </div>
                    </div>
                </div>

                <div class="overflow-hidden rounded-xl border border-gray-100 bg-white shadow-sm">
                    <div class="flex items-center justify-between px-5 py-4">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">Slot Tersedia</p>
                            <p class="mt-1 text-2xl font-bold text-gray-800">{{ stats.available_slots }}</p>
                            <p class="mt-1 text-xs" :class="stats.slot_status === 'Kuota Penuh' ? 'text-red-500' : 'text-green-600'">
                                {{ stats.slot_status }}
                            </p>
                        </div>
                        <div class="flex h-12 w-12 items-center justify-center rounded-lg" :class="stats.slot_status === 'Kuota Penuh' ? 'bg-red-50' : 'bg-green-50'">
                            <UserCheck :class="stats.slot_status === 'Kuota Penuh' ? 'h-6 w-6 text-red-500' : 'h-6 w-6 text-green-500'" />
                        </div>
                    </div>
                </div>
            </div>

            <!-- Users Table -->
            <div class="overflow-hidden rounded-xl border border-gray-100 bg-white shadow-sm">
                <div class="border-b border-gray-100 px-5 py-4">
                    <h2 class="font-semibold text-gray-800">Daftar User</h2>
                    <p class="mt-1 text-sm text-gray-500">Kelola semua user yang terdaftar</p>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b border-gray-100 bg-gray-50">
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Nama</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Email</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Annual Leave</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Sick Leave</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-if="users.length === 0">
                                <td colspan="5" class="px-4 py-10 text-center text-sm text-gray-400">
                                    <div class="flex flex-col items-center gap-2">
                                        <Users class="h-12 w-12 text-gray-300" />
                                        <p class="font-medium">Belum ada user</p>
                                        <p>Mulai dengan menambahkan user baru.</p>
                                    </div>
                                </td>
                            </tr>
                            <tr v-for="user in users" :key="user.id" class="border-b border-gray-50 transition-colors hover:bg-gray-50">
                                <td class="px-4 py-3 font-medium text-gray-800">
                                    <div>
                                        <div class="font-medium">{{ user.name }}</div>
                                        <div class="text-xs text-gray-500">Dibuat: {{ user.created_at }}</div>
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-gray-600">{{ user.email }}</td>
                                <td class="px-4 py-3 text-gray-600">{{ user.annual_leave }}</td>
                                <td class="px-4 py-3 text-gray-600">{{ user.sick_leave }}</td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-2">
                                        <button
                                            @click="openPasswordModal(user)"
                                            class="rounded-lg bg-blue-500 px-3 py-1.5 text-xs font-medium text-white transition-colors hover:bg-blue-600"
                                        >
                                            <Key class="w-3 h-3 mr-1 inline-block" />
                                            Password
                                        </button>
                                        <button
                                            @click="deleteUser(user)"
                                            :disabled="stats.total_users <= 1"
                                            class="rounded-lg bg-red-500 px-3 py-1.5 text-xs font-medium text-white transition-colors hover:bg-red-600 disabled:opacity-50 disabled:cursor-not-allowed"
                                        >
                                            <Trash2 class="w-3 h-3 mr-1 inline-block" />
                                            Hapus
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Add User Modal -->
        <div v-if="showAddModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-6">
            <div class="max-w-lg w-full overflow-hidden rounded-xl border-2 border-blue-400 bg-white shadow-sm">
                <div class="border-b border-blue-200 bg-blue-50 px-5 py-3">
                    <h3 class="text-sm font-semibold text-blue-800">Tambah User Baru</h3>
                    <p class="text-xs text-blue-600 mt-1">Leave balance otomatis ter-assign saat user dibuat.</p>
                </div>
                <form @submit.prevent="submitAddUser" class="space-y-4 p-5">
                    <div>
                        <label class="mb-1 block text-xs font-semibold text-gray-700">Nama Lengkap</label>
                        <input
                            v-model="addForm.name"
                            type="text"
                            required
                            placeholder="Budi Santoso"
                            class="w-full rounded-lg border border-gray-200 px-3 py-2 text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-blue-400"
                        />
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="mb-1 block text-xs font-semibold text-gray-700">Email</label>
                            <input
                                v-model="addForm.email"
                                type="email"
                                required
                                placeholder="budi@energeek.id"
                                class="w-full rounded-lg border border-gray-200 px-3 py-2 text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-blue-400"
                            />
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-semibold text-gray-700">Password</label>
                            <input
                                v-model="addForm.password"
                                type="password"
                                required
                                placeholder="Min. 8 karakter"
                                class="w-full rounded-lg border border-gray-200 px-3 py-2 text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-blue-400"
                            />
                        </div>
                    </div>

                    <!-- Auto-assign info -->
                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-3 text-sm">
                        <div class="flex items-center text-blue-700">
                            <span class="mr-2">🔒</span>
                            <span class="font-medium">Auto-assign: Annual Leave (12 hari), Sick Leave (10 hari)</span>
                        </div>
                    </div>

                    <div class="flex items-center gap-3 pt-1">
                        <button
                            type="submit"
                            class="rounded-lg bg-blue-500 px-4 py-2 text-sm font-semibold text-white transition-colors hover:bg-blue-600"
                        >
                            Simpan User
                        </button>
                        <button
                            type="button"
                            @click="showAddModal = false"
                            class="text-sm text-gray-500 hover:text-gray-700"
                        >
                            Batal
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Update Password Modal -->
        <div v-if="showPasswordModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-6">>
            <div class="max-w-md w-full overflow-hidden rounded-xl border-2 border-orange-400 bg-white shadow-sm">
                <div class="border-b border-orange-200 bg-orange-50 px-5 py-3">
                    <h3 class="text-sm font-semibold text-orange-800">Update Password — {{ selectedUser?.name }}</h3>
                </div>
                <form @submit.prevent="submitUpdatePassword" class="space-y-4 p-5">
                    <div class="text-sm text-gray-600">
                        <p><span class="font-medium">Email:</span> {{ selectedUser?.email }}</p>
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-semibold text-gray-700">Password Baru</label>
                        <input
                            v-model="passwordForm.password"
                            type="password"
                            required
                            placeholder="Minimal 8 karakter dengan huruf dan angka"
                            class="w-full rounded-lg border border-gray-200 px-3 py-2 text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-orange-400"
                        />
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-semibold text-gray-700">Konfirmasi Password</label>
                        <input
                            v-model="passwordForm.password_confirmation"
                            type="password"
                            required
                            placeholder="Ketik ulang password baru"
                            class="w-full rounded-lg border border-gray-200 px-3 py-2 text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-orange-400"
                        />
                    </div>
                    <div class="flex items-center gap-3 pt-1">
                        <button
                            type="submit"
                            class="rounded-lg bg-orange-500 px-4 py-2 text-sm font-semibold text-white transition-colors hover:bg-orange-600"
                        >
                            Update Password
                        </button>
                        <button type="button" @click="showPasswordModal = false" class="text-sm text-gray-500 hover:text-gray-700">Batal</button>
                    </div>
                </form>
            </div>
        </div>
    </AppLayout>
</template>