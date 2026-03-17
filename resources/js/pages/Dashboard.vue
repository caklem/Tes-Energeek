<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import { CheckCircle, Clock, Search, Filter, Trash2, XCircle } from 'lucide-vue-next';
import { ref, computed } from 'vue';
import AppLayout from '@/layouts/AppLayout.vue';

interface LeaveRequest {
    id: number;
    user: string;
    user_id: number;
    type: string;
    leave_type_id: number;
    start_date: string;
    end_date: string;
    total_days: number;
    reason: string;
    status: string;
    remaining_balance: number;
}

interface AllRequest {
    id: number;
    user: string;
    type: string;
    start_date: string;
    end_date: string;
    total_days: number;
    reason: string;
    status: string;
    responded_by: string;
    responded_at: string;
    admin_notes: string;
    created_at: string;
}

const props = defineProps<{
    stats: { pending: number; approved: number; rejected: number };
    pendingRequests: LeaveRequest[];
    allRequests: AllRequest[];
    users: Array<{ id: number; name: string; email: string }>;
}>();

const approving = ref<LeaveRequest | null>(null);
const rejecting = ref<LeaveRequest | null>(null);
const deleting = ref<AllRequest | null>(null);
const approveNotes = ref('');
const rejectNotes = ref('');

// Search and filter states
const searchQuery = ref('');
const statusFilter = ref('all');
const typeFilter = ref('all');

// Role switcher states
const currentRole = ref('Admin');
const showRoleModal = ref(false);
const selectedUserId = ref<string>('');

// Role switcher functions
const switchToUser = () => {
    showRoleModal.value = true;
};

const switchToAdmin = () => {
    currentRole.value = 'Admin';
};

const confirmUserSwitch = () => {
    if (!selectedUserId.value) {
        alert('Silakan pilih user terlebih dahulu');
        return;
    }
    // Redirect to user dashboard with user_id as query param
    router.visit(`/user/quota?user_id=${selectedUserId.value}`);
};

const closeRoleModal = () => {
    showRoleModal.value = false;
    selectedUserId.value = ''; // Reset selection
};

// Get unique leave types for filter
const leaveTypes = computed(() => {
    const types = new Set<string>();
    props.pendingRequests.forEach(req => types.add(req.type));
    props.allRequests.forEach(req => types.add(req.type));
    return Array.from(types).sort();
});

// Filtered pending requests
const filteredPendingRequests = computed(() => {
    return props.pendingRequests.filter(req => {
        const matchesSearch = !searchQuery.value ||
            req.user.toLowerCase().includes(searchQuery.value.toLowerCase()) ||
            req.type.toLowerCase().includes(searchQuery.value.toLowerCase()) ||
            req.reason.toLowerCase().includes(searchQuery.value.toLowerCase());

        const matchesType = typeFilter.value === 'all' || req.type === typeFilter.value;

        return matchesSearch && matchesType;
    });
});

// Filtered all requests
const filteredAllRequests = computed(() => {
    return props.allRequests.filter(req => {
        const matchesSearch = !searchQuery.value ||
            req.user.toLowerCase().includes(searchQuery.value.toLowerCase()) ||
            req.type.toLowerCase().includes(searchQuery.value.toLowerCase()) ||
            req.reason.toLowerCase().includes(searchQuery.value.toLowerCase()) ||
            req.responded_by.toLowerCase().includes(searchQuery.value.toLowerCase());

        const matchesStatus = statusFilter.value === 'all' || req.status === statusFilter.value;
        const matchesType = typeFilter.value === 'all' || req.type === typeFilter.value;

        return matchesSearch && matchesStatus && matchesType;
    });
});

function confirmApprove(req: LeaveRequest) {
    approving.value = req;
    rejecting.value = null;
    approveNotes.value = '';
}

function confirmReject(req: LeaveRequest) {
    rejecting.value = req;
    approving.value = null;
    rejectNotes.value = '';
}

function submitApprove() {
    if (!approving.value) return;
    router.post(`/leave-requests/${approving.value.id}/approve`, { admin_notes: approveNotes.value }, {
        onSuccess: () => { approving.value = null; approveNotes.value = ''; },
    });
}

function submitReject() {
    if (!rejecting.value) return;
    router.post(`/leave-requests/${rejecting.value.id}/reject`, { admin_notes: rejectNotes.value }, {
        onSuccess: () => { rejecting.value = null; rejectNotes.value = ''; },
    });
}

function confirmDelete(req: AllRequest) {
    deleting.value = req;
}

function submitDelete() {
    if (!deleting.value) return;
    router.delete(`/leave-requests/${deleting.value.id}`, {
        onSuccess: () => { deleting.value = null; },
    });
}
</script>

<template>
    <Head title="Dashboard" />

    <AppLayout :breadcrumbs="[]">
        <div class="min-h-screen bg-gray-50 space-y-6 p-6">
            <!-- Header -->
            <div class="flex items-start justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Semua Leave Request</h1>
                    <p class="mt-1 text-sm text-gray-500">Kelola dan respond permohonan cuti dari semua user.</p>
                </div>
                <div class="flex items-center gap-2">
                    <span class="rounded border border-gray-200 bg-white px-2 py-1 text-xs font-medium text-gray-500">Role</span>
                    <button
                        @click="switchToAdmin"
                        :class="currentRole === 'Admin' ? 'bg-blue-500 text-white' : 'border border-gray-200 bg-white text-gray-600 hover:bg-gray-50'"
                        class="rounded px-2.5 py-1 text-xs font-medium transition-colors"
                    >
                        Admin
                    </button>
                    <button
                        @click="switchToUser"
                        :class="currentRole === 'User' ? 'bg-blue-500 text-white' : 'border border-gray-200 bg-white text-gray-600 hover:bg-gray-50'"
                        class="rounded px-2.5 py-1 text-xs font-medium transition-colors"
                    >
                        User
                    </button>
                    <span class="rounded border border-gray-200 bg-white px-2.5 py-1 text-xs font-medium text-gray-500">Show All</span>
                </div>
            </div>

            <!-- Search and Filters -->
            <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                <!-- Search Input -->
                <div class="relative flex-1 max-w-md">
                    <Search class="absolute left-3 top-1/2 transform -translate-y-1/2 size-4 text-gray-400" />
                    <input
                        v-model="searchQuery"
                        type="text"
                        placeholder="Cari berdasarkan nama, tipe cuti, atau alasan..."
                        class="w-full pl-10 pr-4 py-2.5 text-sm border border-gray-200 rounded-lg bg-white text-gray-900 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                    />
                </div>

                <!-- Filters -->
                <div class="flex items-center gap-3">
                    <div class="flex items-center gap-2">
                        <Filter class="size-4 text-gray-500" />
                        <span class="text-sm font-medium text-gray-700">Filter:</span>
                    </div>

                    <!-- Status Filter -->
                    <select
                        v-model="statusFilter"
                        class="px-3 py-2 text-sm border border-gray-200 rounded-lg bg-white text-gray-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                    >
                        <option value="all">Semua Status</option>
                        <option value="pending">Pending</option>
                        <option value="approved">Approved</option>
                        <option value="rejected">Rejected</option>
                        <option value="cancelled">Cancelled</option>
                    </select>

                    <!-- Type Filter -->
                    <select
                        v-model="typeFilter"
                        class="px-3 py-2 text-sm border border-gray-200 rounded-lg bg-white text-gray-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                    >
                        <option value="all">Semua Tipe</option>
                        <option v-for="type in leaveTypes" :key="type" :value="type">
                            {{ type }}
                        </option>
                    </select>

                    <!-- Clear Filters -->
                    <button
                        v-if="searchQuery || statusFilter !== 'all' || typeFilter !== 'all'"
                        @click="searchQuery = ''; statusFilter = 'all'; typeFilter = 'all';"
                        class="px-3 py-2 text-sm text-gray-600 hover:text-gray-800 border border-gray-200 rounded-lg bg-white hover:bg-gray-50 transition-colors"
                    >
                        Clear
                    </button>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="grid grid-cols-3 gap-4">
                <div class="flex items-center gap-4 rounded-xl border border-gray-100 bg-white p-5 shadow-sm">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-yellow-50">
                        <Clock class="size-6 text-yellow-500" />
                    </div>
                    <div>
                        <p class="text-3xl font-bold text-gray-900">{{ props.stats.pending }}</p>
                        <p class="text-sm text-gray-500">Menunggu keputusan</p>
                    </div>
                </div>
                <div class="flex items-center gap-4 rounded-xl border border-gray-100 bg-white p-5 shadow-sm">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-green-50">
                        <CheckCircle class="size-6 text-green-500" />
                    </div>
                    <div>
                        <p class="text-3xl font-bold text-gray-900">{{ props.stats.approved }}</p>
                        <p class="text-sm text-gray-500">Disetujui</p>
                    </div>
                </div>
                <div class="flex items-center gap-4 rounded-xl border border-gray-100 bg-white p-5 shadow-sm">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-red-50">
                        <XCircle class="size-6 text-red-500" />
                    </div>
                    <div>
                        <p class="text-3xl font-bold text-gray-900">{{ props.stats.rejected }}</p>
                        <p class="text-sm text-gray-500">Ditolak</p>
                    </div>
                </div>
            </div>

            <!-- Pending Table -->
            <div class="overflow-hidden rounded-xl border border-gray-100 bg-white shadow-sm">
                <div class="flex items-center justify-between border-b border-gray-100 px-5 py-4">
                    <div>
                        <h2 class="font-semibold text-gray-800">Perlu Tindakan</h2>
                        <p v-if="searchQuery || typeFilter !== 'all'" class="mt-1 text-sm text-gray-500">
                            {{ filteredPendingRequests.length }} request ditemukan
                        </p>
                    </div>
                    <div class="flex items-center gap-3">
                        <span v-if="searchQuery || typeFilter !== 'all'" class="text-sm text-blue-600">
                            Filter aktif
                        </span>
                        <span
                            v-if="props.stats.pending"
                            class="inline-flex items-center gap-1.5 rounded-full bg-orange-50 px-2.5 py-1 text-xs font-medium text-orange-600"
                        >
                            <span class="h-1.5 w-1.5 rounded-full bg-orange-500" />
                            {{ props.stats.pending }} total pending
                        </span>
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b border-gray-100 bg-gray-50">
                                <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">User</th>
                                <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Tipe</th>
                                <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Tanggal</th>
                                <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Hari</th>
                                <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Alasan</th>
                                <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Status</th>
                                <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-if="filteredPendingRequests.length === 0">
                                <td colspan="7" class="px-5 py-10 text-center text-sm text-gray-400">
                                    <span v-if="searchQuery || typeFilter !== 'all'">
                                        Tidak ada request pending yang sesuai dengan filter.
                                    </span>
                                    <span v-else>
                                        Tidak ada request pending.
                                    </span>
                                </td>
                            </tr>
                            <tr
                                v-for="req in filteredPendingRequests"
                                :key="req.id"
                                class="border-b border-gray-50 transition-colors hover:bg-gray-50"
                            >
                                <td class="px-5 py-3.5 font-medium text-gray-800">{{ req.user }}</td>
                                <td class="px-5 py-3.5 text-gray-600">{{ req.type }}</td>
                                <td class="px-5 py-3.5 whitespace-nowrap text-gray-600">{{ req.start_date }} – {{ req.end_date }}</td>
                                <td class="px-5 py-3.5 text-gray-600">{{ req.total_days }}</td>
                                <td class="max-w-[180px] truncate px-5 py-3.5 text-gray-600">{{ req.reason }}</td>
                                <td class="px-5 py-3.5">
                                    <span class="inline-flex items-center gap-1 rounded-full bg-orange-50 px-2 py-0.5 text-xs font-medium text-orange-600">
                                        <span class="h-1.5 w-1.5 rounded-full bg-orange-400" />
                                        pending
                                    </span>
                                </td>
                                <td class="px-5 py-3.5">
                                    <div class="flex items-center gap-2">
                                        <button
                                            @click="confirmApprove(req)"
                                            class="rounded-lg bg-green-500 px-3 py-1.5 text-xs font-medium text-white transition-colors hover:bg-green-600"
                                        >
                                            Approve
                                        </button>
                                        <button
                                            @click="confirmReject(req)"
                                            class="rounded-lg bg-red-500 px-3 py-1.5 text-xs font-medium text-white transition-colors hover:bg-red-600"
                                        >
                                            Reject
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Action Cards -->
            <div
                v-if="approving || rejecting"
                class="grid gap-4"
                :class="approving && rejecting ? 'grid-cols-2' : 'grid-cols-1 max-w-lg'"
            >
                <!-- Approve Card -->
                <div v-if="approving" class="overflow-hidden rounded-xl border-2 border-green-400 bg-white shadow-sm">
                    <div class="border-b border-green-200 bg-green-50 px-5 py-3">
                        <h3 class="text-sm font-semibold text-green-800">Approve Request — {{ approving.user }}</h3>
                    </div>
                    <div class="space-y-3 p-5">
                        <div class="space-y-1 text-sm text-gray-600">
                            <p><span class="font-medium">Tipe:</span> {{ approving.type }}</p>
                            <p><span class="font-medium">Tanggal:</span> {{ approving.start_date }} – {{ approving.end_date }}</p>
                            <p><span class="font-medium">Total:</span> {{ approving.total_days }} hari</p>
                            <p><span class="font-medium">Sisa Balance:</span>
                                <span class="font-semibold text-green-600">{{ approving.remaining_balance }} hari</span>
                            </p>
                            <p><span class="font-medium">Alasan:</span> {{ approving.reason }}</p>
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-semibold text-gray-700">Catatan Admin</label>
                            <textarea
                                v-model="approveNotes"
                                rows="2"
                                placeholder="Catatan opsional..."
                                class="w-full resize-none rounded-lg border border-gray-200 px-3 py-2 text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-green-400"
                            />
                        </div>
                        <div class="flex items-center gap-3 pt-1">
                            <button
                                @click="submitApprove"
                                class="rounded-lg bg-green-500 px-4 py-2 text-sm font-semibold text-white transition-colors hover:bg-green-600"
                            >
                                Konfirmasi Approve
                            </button>
                            <button @click="approving = null" class="text-sm text-gray-500 hover:text-gray-700">Batal</button>
                        </div>
                    </div>
                </div>

                <!-- Reject Card -->
                <div v-if="rejecting" class="overflow-hidden rounded-xl border-2 border-red-400 bg-white shadow-sm">
                    <div class="border-b border-red-200 bg-red-50 px-5 py-3">
                        <h3 class="text-sm font-semibold text-red-800">Reject Request — {{ rejecting.user }}</h3>
                    </div>
                    <div class="space-y-3 p-5">
                        <div class="space-y-1 text-sm text-gray-600">
                            <p><span class="font-medium">Tipe:</span> {{ rejecting.type }}</p>
                            <p><span class="font-medium">Tanggal:</span> {{ rejecting.start_date }} – {{ rejecting.end_date }}</p>
                            <p><span class="font-medium">Total:</span> {{ rejecting.total_days }} hari</p>
                            <p><span class="font-medium">Sisa Balance:</span>
                                <span class="font-semibold text-green-600">{{ rejecting.remaining_balance }} hari</span>
                            </p>
                            <p><span class="font-medium">Alasan:</span> {{ rejecting.reason }}</p>
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-semibold text-gray-700">Catatan Admin</label>
                            <textarea
                                v-model="rejectNotes"
                                rows="2"
                                placeholder="Catatan opsional..."
                                class="w-full resize-none rounded-lg border border-gray-200 px-3 py-2 text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-red-400"
                            />
                        </div>
                        <div class="flex items-center gap-3 pt-1">
                            <button
                                @click="submitReject"
                                class="rounded-lg bg-red-500 px-4 py-2 text-sm font-semibold text-white transition-colors hover:bg-red-600"
                            >
                                Konfirmasi Reject
                            </button>
                            <button @click="rejecting = null" class="text-sm text-gray-500 hover:text-gray-700">Batal</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Delete Confirmation Modal -->
            <div v-if="deleting" class="max-w-sm">
                <div class="overflow-hidden rounded-xl border-2 border-red-400 bg-white shadow-sm">
                    <div class="border-b border-red-200 bg-red-50 px-5 py-3">
                        <h3 class="text-sm font-semibold text-red-800">Konfirmasi Hapus Request</h3>
                    </div>
                    <div class="space-y-3 p-5">
                        <div class="space-y-1 text-sm text-gray-600">
                            <p><span class="font-medium">User:</span> {{ deleting.user }}</p>
                            <p><span class="font-medium">Tipe:</span> {{ deleting.type }}</p>
                            <p><span class="font-medium">Tanggal:</span> {{ deleting.start_date }} – {{ deleting.end_date }}</p>
                            <p><span class="font-medium">Status:</span> {{ deleting.status }}</p>
                        </div>
                        <div class="rounded-lg bg-red-50 p-3">
                            <p class="text-sm text-red-700">
                                <strong>Peringatan:</strong> Data akan dihapus permanen (soft delete). Hanya request dengan status final yang bisa dihapus.
                            </p>
                        </div>
                        <div class="flex items-center gap-3 pt-1">
                            <button
                                @click="submitDelete"
                                class="rounded-lg bg-red-500 px-4 py-2 text-sm font-semibold text-white transition-colors hover:bg-red-600"
                            >
                                Ya, Hapus
                            </button>
                            <button @click="deleting = null" class="text-sm text-gray-500 hover:text-gray-700">Batal</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- History Table -->
            <div class="overflow-hidden rounded-xl border border-gray-100 bg-white shadow-sm">
                <div class="border-b border-gray-100 px-5 py-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <h2 class="font-semibold text-gray-800">Riwayat Semua Request</h2>
                            <p class="mt-1 text-sm text-gray-500">
                                <span v-if="searchQuery || statusFilter !== 'all' || typeFilter !== 'all'">
                                    {{ filteredAllRequests.length }} request ditemukan
                                </span>
                                <span v-else>
                                    50 request terbaru dari semua user
                                </span>
                            </p>
                        </div>
                        <div v-if="searchQuery || statusFilter !== 'all' || typeFilter !== 'all'" class="text-sm text-blue-600">
                            Filter aktif
                        </div>
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b border-gray-100 bg-gray-50">
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">User</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Tipe</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Tanggal</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Hari</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Status</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Admin</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Tanggal Response</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Alasan</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-if="filteredAllRequests.length === 0">
                                <td colspan="9" class="px-4 py-10 text-center text-sm text-gray-400">
                                    <span v-if="searchQuery || statusFilter !== 'all' || typeFilter !== 'all'">
                                        Tidak ada request yang sesuai dengan filter.
                                    </span>
                                    <span v-else>
                                        Tidak ada riwayat request.
                                    </span>
                                </td>
                            </tr>
                            <tr
                                v-for="req in filteredAllRequests"
                                :key="`all-${req.id}`"
                                class="border-b border-gray-50 transition-colors hover:bg-gray-50"
                            >
                                <td class="px-4 py-3 font-medium text-gray-800">{{ req.user }}</td>
                                <td class="px-4 py-3 text-gray-600">{{ req.type }}</td>
                                <td class="px-4 py-3 whitespace-nowrap text-gray-600">{{ req.start_date }} – {{ req.end_date }}</td>
                                <td class="px-4 py-3 text-gray-600">{{ req.total_days }}</td>
                                <td class="px-4 py-3">
                                    <span
                                        v-if="req.status === 'pending'"
                                        class="inline-flex items-center gap-1 rounded-full bg-orange-50 px-2 py-0.5 text-xs font-medium text-orange-600"
                                    >
                                        <span class="h-1.5 w-1.5 rounded-full bg-orange-400" />
                                        pending
                                    </span>
                                    <span
                                        v-else-if="req.status === 'approved'"
                                        class="inline-flex items-center gap-1 rounded-full bg-green-50 px-2 py-0.5 text-xs font-medium text-green-600"
                                    >
                                        <span class="h-1.5 w-1.5 rounded-full bg-green-400" />
                                        approved
                                    </span>
                                    <span
                                        v-else-if="req.status === 'rejected'"
                                        class="inline-flex items-center gap-1 rounded-full bg-red-50 px-2 py-0.5 text-xs font-medium text-red-600"
                                    >
                                        <span class="h-1.5 w-1.5 rounded-full bg-red-400" />
                                        rejected
                                    </span>
                                    <span
                                        v-else
                                        class="inline-flex items-center gap-1 rounded-full bg-gray-50 px-2 py-0.5 text-xs font-medium text-gray-600"
                                    >
                                        {{ req.status }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-gray-600">{{ req.responded_by }}</td>
                                <td class="px-4 py-3 text-gray-600 whitespace-nowrap">{{ req.responded_at }}</td>
                                <td class="max-w-[150px] truncate px-4 py-3 text-gray-600">{{ req.reason }}</td>
                                <td class="px-4 py-3">
                                    <button
                                        v-if="req.status === 'approved' || req.status === 'rejected' || req.status === 'cancelled'"
                                        @click="confirmDelete(req)"
                                        class="flex items-center gap-1 rounded bg-red-100 px-2 py-1 text-xs font-medium text-red-700 hover:bg-red-200 transition-colors"
                                        title="Hapus request"
                                    >
                                        <Trash2 class="size-3" />
                                        Hapus
                                    </button>
                                    <span v-else class="text-xs text-gray-400">-</span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Role Switch Modal -->
        <div v-if="showRoleModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-6">
            <div class="w-full max-w-md bg-white rounded-lg shadow-lg">
                <div class="p-6 border-b">
                    <h3 class="text-lg font-semibold text-gray-900">Switch ke User Dashboard</h3>
                    <p class="mt-2 text-sm text-gray-600">
                        Anda akan masuk ke halaman user untuk melihat kuota cuti dan mengajukan permohonan cuti.
                    </p>
                </div>

                <div class="p-6">
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Pilih User</label>
                        <select
                            v-model="selectedUserId"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white text-gray-900"
                            required
                        >
                            <option value="">-- Pilih User --</option>
                            <option v-for="user in props.users" :key="user.id" :value="user.id">
                                {{ user.name }} ({{ user.email }})
                            </option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <div class="flex items-center p-4 bg-blue-50 rounded-lg">
                            <div class="flex-shrink-0">
                                <CheckCircle class="h-5 w-5 text-blue-400" />
                            </div>
                            <div class="ml-3">
                                <p class="text-sm font-medium text-blue-800">
                                    Fitur User Dashboard
                                </p>
                                <p class="mt-1 text-sm text-blue-700">
                                    • Lihat sisa kuota cuti (Annual & Sick Leave)<br>
                                    • Progress bar penggunaan cuti<br>
                                    • Stats permohonan (Pending, Approved, Rejected)
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="flex justify-end space-x-3">
                        <button
                            type="button"
                            @click="closeRoleModal"
                            class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50"
                        >
                            Batal
                        </button>
                        <button
                            type="button"
                            @click="confirmUserSwitch"
                            :disabled="!selectedUserId"
                            class="rounded-lg bg-blue-500 px-4 py-2 text-sm font-semibold text-white transition-colors hover:bg-blue-600 disabled:bg-gray-400 disabled:cursor-not-allowed"
                        >
                            Masuk User Dashboard
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
