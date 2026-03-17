<template>
    <Head title="Riwayat Cuti" />

    <AppLayout :breadcrumbs="[]">
        <div class="min-h-screen bg-gray-50 space-y-6 p-6">
            <!-- Header -->
            <div class="flex items-start justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Riwayat Cuti</h1>
                    <p class="mt-1 text-sm text-gray-500">Kelola dan lihat riwayat permohonan cuti Anda.</p>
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
                </div>
            </div>

            <div v-if="$page.props.flash?.success" class="rounded-xl border border-green-200 bg-green-50 p-4">
                <p class="text-sm font-medium text-green-700">{{ $page.props.flash.success }}</p>
            </div>

            <div v-if="$page.props.flash?.pending_notice" class="rounded-xl border border-yellow-200 bg-yellow-50 p-4">
                <div class="flex items-center gap-2">
                    <Clock class="size-4 text-yellow-600" />
                    <p class="text-sm font-semibold text-yellow-700">Status pengajuan terbaru: pending</p>
                </div>
                <p class="mt-1 text-sm text-yellow-700">{{ $page.props.flash.pending_notice }}</p>
            </div>

            <!-- Stats Cards -->
            <div class="grid grid-cols-4 gap-4">
                <div class="flex items-center gap-4 rounded-xl border border-gray-100 bg-white p-5 shadow-sm">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-50">
                        <FileText class="size-6 text-blue-500" />
                    </div>
                    <div>
                        <p class="text-3xl font-bold text-gray-900">{{ totalRequests }}</p>
                        <p class="text-sm text-gray-500">Total Permohonan</p>
                    </div>
                </div>
                <div class="flex items-center gap-4 rounded-xl border border-gray-100 bg-white p-5 shadow-sm">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-yellow-50">
                        <Clock class="size-6 text-yellow-500" />
                    </div>
                    <div>
                        <p class="text-3xl font-bold text-gray-900">{{ pendingRequests }}</p>
                        <p class="text-sm text-gray-500">Menunggu Persetujuan</p>
                    </div>
                </div>
                <div class="flex items-center gap-4 rounded-xl border border-gray-100 bg-white p-5 shadow-sm">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-green-50">
                        <CheckCircle class="size-6 text-green-500" />
                    </div>
                    <div>
                        <p class="text-3xl font-bold text-gray-900">{{ approvedRequests }}</p>
                        <p class="text-sm text-gray-500">Disetujui</p>
                    </div>
                </div>
                <div class="flex items-center gap-4 rounded-xl border border-gray-100 bg-white p-5 shadow-sm">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-red-50">
                        <XCircle class="size-6 text-red-500" />
                    </div>
                    <div>
                        <p class="text-3xl font-bold text-gray-900">{{ rejectedRequests }}</p>
                        <p class="text-sm text-gray-500">Ditolak</p>
                    </div>
                </div>
            </div>

            <!-- History Table -->
            <div class="overflow-hidden rounded-xl border border-gray-100 bg-white shadow-sm">
                <div class="border-b border-gray-100 px-5 py-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <h2 class="font-semibold text-gray-800">Riwayat Permohonan Cuti</h2>
                            <p class="mt-1 text-sm text-gray-500">Semua permohonan cuti yang pernah diajukan</p>
                        </div>
                        <button
                            @click="redirectToRequest"
                            class="flex items-center gap-2 rounded-lg bg-blue-500 px-4 py-2 text-sm font-semibold text-white transition-colors hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
                        >
                            <Plus class="size-4" />
                            Ajukan Cuti Baru
                        </button>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="border-b border-gray-100 bg-gray-50">
                            <tr>
                                <th class="px-5 py-4 text-left text-xs font-medium uppercase tracking-wider text-gray-500">
                                    Jenis Cuti
                                </th>
                                <th class="px-5 py-4 text-left text-xs font-medium uppercase tracking-wider text-gray-500">
                                    Tanggal
                                </th>
                                <th class="px-5 py-4 text-left text-xs font-medium uppercase tracking-wider text-gray-500">
                                    Durasi
                                </th>
                                <th class="px-5 py-4 text-left text-xs font-medium uppercase tracking-wider text-gray-500">
                                    Alasan
                                </th>
                                <th class="px-5 py-4 text-left text-xs font-medium uppercase tracking-wider text-gray-500">
                                    Status
                                </th>
                                <th class="px-5 py-4 text-left text-xs font-medium uppercase tracking-wider text-gray-500">
                                    Catatan Admin
                                </th>
                                <th class="px-5 py-4 text-left text-xs font-medium uppercase tracking-wider text-gray-500">
                                    Tanggal Pengajuan
                                </th>
                                <th class="px-5 py-4 text-center text-xs font-medium uppercase tracking-wider text-gray-500">
                                    Aksi
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 bg-white">
                            <tr v-if="requests.length === 0">
                                <td colspan="8" class="px-5 py-8 text-center text-gray-500">
                                    <div class="flex flex-col items-center">
                                        <FileText class="size-12 text-gray-300 mb-3" />
                                        <p class="text-sm text-gray-500">Belum ada riwayat permohonan cuti</p>
                                        <p class="text-xs text-gray-400 mt-1">Ajukan permohonan cuti pertama Anda</p>
                                    </div>
                                </td>
                            </tr>
                            <tr v-for="request in requests" :key="request.id" class="hover:bg-gray-50">
                                <td class="px-5 py-4 text-sm text-gray-900">
                                    <div class="flex items-center">
                                        <Calendar class="size-4 text-gray-400 mr-2" />
                                        {{ request.type }}
                                    </div>
                                </td>
                                <td class="px-5 py-4 text-sm text-gray-900">
                                    <div>
                                        <p class="font-medium">{{ request.date_range }}</p>
                                        <p class="text-xs text-gray-500">{{ request.start_date }} - {{ request.end_date }}</p>
                                    </div>
                                </td>
                                <td class="px-5 py-4 text-sm text-gray-900">
                                    <span class="inline-flex items-center rounded-full bg-blue-50 px-2 py-1 text-xs font-medium text-blue-700">
                                        {{ request.total_days }} hari
                                    </span>
                                </td>
                                <td class="px-5 py-4 text-sm text-gray-900">
                                    <p class="max-w-xs truncate" :title="request.reason">{{ request.reason }}</p>
                                </td>
                                <td class="px-5 py-4">
                                    <span
                                        :class="{
                                            'bg-yellow-50 text-yellow-700': request.status === 'pending',
                                            'bg-green-50 text-green-700': request.status === 'approved',
                                            'bg-red-50 text-red-700': request.status === 'rejected',
                                            'bg-gray-50 text-gray-700': request.status === 'cancelled'
                                        }"
                                        class="inline-flex items-center rounded-full px-2 py-1 text-xs font-medium capitalize"
                                    >
                                        <div
                                            :class="{
                                                'bg-yellow-400': request.status === 'pending',
                                                'bg-green-400': request.status === 'approved',
                                                'bg-red-400': request.status === 'rejected',
                                                'bg-gray-400': request.status === 'cancelled'
                                            }"
                                            class="mr-1.5 h-1.5 w-1.5 rounded-full"
                                        ></div>
                                        {{ getStatusLabel(request.status) }}
                                    </span>
                                </td>
                                <td class="px-5 py-4 text-sm text-gray-900">
                                    <div v-if="request.admin_notes !== '-'">
                                        <p class="max-w-xs truncate" :title="request.admin_notes">{{ request.admin_notes }}</p>
                                        <p v-if="request.responded_by !== '-'" class="text-xs text-gray-500">
                                            oleh {{ request.responded_by }} - {{ request.responded_at }}
                                        </p>
                                    </div>
                                    <span v-else class="text-gray-400">-</span>
                                </td>
                                <td class="px-5 py-4 text-sm text-gray-500">
                                    {{ request.created_at }}
                                </td>
                                <td class="px-5 py-4 text-center">
                                    <div class="flex justify-center gap-2">
                                        <button
                                            v-if="request.can_cancel"
                                            @click="cancelRequest(request)"
                                            class="inline-flex items-center rounded-md border border-orange-200 bg-orange-50 px-2.5 py-1.5 text-xs font-medium text-orange-700 transition-colors hover:bg-orange-100 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:ring-offset-2"
                                        >
                                            <Ban class="size-3 mr-1" />
                                            Batal
                                        </button>
                                        <button
                                            v-if="request.can_delete"
                                            @click="deleteRequest(request.id)"
                                            class="inline-flex items-center rounded-md border border-red-200 bg-red-50 px-2.5 py-1.5 text-xs font-medium text-red-700 transition-colors hover:bg-red-100 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2"
                                        >
                                            <Trash2 class="size-3 mr-1" />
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

        <!-- Cancel Request Modal -->
        <div v-if="showCancelModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-6">
            <div class="w-full max-w-md bg-white rounded-lg shadow-lg">
                <div class="p-6 border-b">
                    <h3 class="text-lg font-semibold text-gray-900">Konfirmasi Pembatalan</h3>
                    <p class="mt-2 text-sm text-gray-600">
                        Yakin ingin membatalkan permohonan cuti ini?
                    </p>
                </div>

                <div class="p-6">
                    <div v-if="selectedRequest" class="mb-4">
                        <div class="flex items-center p-4 bg-orange-50 rounded-lg border border-orange-200">
                            <div class="flex-shrink-0">
                                <Ban class="h-5 w-5 text-orange-500" />
                            </div>
                            <div class="ml-3 flex-1">
                                <p class="text-sm font-medium text-orange-800">
                                    Detail Permohonan
                                </p>
                                <div class="mt-2 text-sm text-orange-700">
                                    <p><strong>Jenis:</strong> {{ selectedRequest.type }}</p>
                                    <p><strong>Tanggal:</strong> {{ selectedRequest.date_range }}</p>
                                    <p><strong>Durasi:</strong> {{ selectedRequest.total_days }} hari</p>
                                    <p><strong>Alasan:</strong> {{ selectedRequest.reason }}</p>
                                </div>
                            </div>
                        </div>
                        <div class="mt-3 p-3 bg-yellow-50 rounded-lg border border-yellow-200">
                            <div class="flex">
                                <div class="flex-shrink-0">
                                    <Clock class="h-5 w-5 text-yellow-500" />
                                </div>
                                <div class="ml-3">
                                    <p class="text-sm text-yellow-800">
                                        <strong>Perhatian:</strong> Permohonan yang sudah dibatalkan tidak dapat dikembalikan ke status pending.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="flex justify-end space-x-3">
                        <button
                            type="button"
                            @click="closeCancelModal"
                            class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
                        >
                            Tidak, Kembali
                        </button>
                        <button
                            type="button"
                            @click="confirmCancel"
                            class="rounded-lg bg-orange-500 px-4 py-2 text-sm font-semibold text-white transition-colors hover:bg-orange-600 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:ring-offset-2"
                        >
                            Ya, Batalkan
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Role Switch Modal -->
        <div v-if="showRoleModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-6">
            <div class="w-full max-w-md bg-white rounded-lg shadow-lg">
                <div class="p-6 border-b">
                    <h3 class="text-lg font-semibold text-gray-900">Switch ke Admin Dashboard</h3>
                    <p class="mt-2 text-sm text-gray-600">
                        Anda akan masuk ke halaman admin untuk mengelola permohonan cuti dan user.
                    </p>
                </div>

                <div class="p-6">
                    <div class="mb-4">
                        <div class="flex items-center p-4 bg-blue-50 rounded-lg">
                            <div class="flex-shrink-0">
                                <CheckCircle class="h-5 w-5 text-blue-400" />
                            </div>
                            <div class="ml-3">
                                <p class="text-sm font-medium text-blue-800">
                                    Fitur Admin Dashboard
                                </p>
                                <p class="mt-1 text-sm text-blue-700">
                                    • Kelola semua permohonan cuti<br>
                                    • Approve/reject permohonan<br>
                                    • Manajemen user dan kuota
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
                            @click="confirmAdminSwitch"
                            class="rounded-lg bg-blue-500 px-4 py-2 text-sm font-semibold text-white transition-colors hover:bg-blue-600"
                        >
                            Masuk Admin Dashboard
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Alert Section -->
        <div v-if="showAlert" class="fixed top-4 right-4 z-50">
            <div
                :class="{
                    'bg-green-50 border-green-200': alertType === 'success',
                    'bg-red-50 border-red-200': alertType === 'error'
                }"
                class="rounded-lg border px-4 py-3 shadow-lg max-w-md"
            >
                <div class="flex items-center">
                    <CheckCircle v-if="alertType === 'success'" class="h-5 w-5 text-green-500 mr-2" />
                    <XCircle v-if="alertType === 'error'" class="h-5 w-5 text-red-500 mr-2" />
                    <div class="flex-1">
                        <p
                            :class="{
                                'text-green-700': alertType === 'success',
                                'text-red-700': alertType === 'error'
                            }"
                            class="text-sm font-medium"
                        >
                            {{ alertMessage }}
                        </p>
                    </div>
                    <button
                        @click="closeAlert"
                        :class="{
                            'text-green-400 hover:text-green-600': alertType === 'success',
                            'text-red-400 hover:text-red-600': alertType === 'error'
                        }"
                        class="ml-3 flex-shrink-0"
                    >
                        <XCircle class="h-5 w-5" />
                    </button>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<script setup lang="ts">
import { computed, ref } from 'vue'
import { router, Head } from '@inertiajs/vue3'
import AppLayout from '@/layouts/AppLayout.vue'
import {
    FileText,
    Calendar,
    Clock,
    CheckCircle,
    XCircle,
    Plus,
    Ban,
    Trash2
} from 'lucide-vue-next'

interface LeaveRequest {
    id: number
    type: string
    start_date: string
    end_date: string
    date_range: string
    total_days: number
    reason: string
    status: string
    admin_notes: string
    responded_by: string
    responded_at: string
    created_at: string
    can_cancel: boolean
    can_delete: boolean
}

interface Props {
    requests: LeaveRequest[]
}

const props = defineProps<Props>()

// Role switcher states
const currentRole = ref('User')
const showRoleModal = ref(false)

// Cancel request modal states
const showCancelModal = ref(false)
const selectedRequest = ref<LeaveRequest | null>(null)

// Alert states
const showAlert = ref(false)
const alertType = ref<'success' | 'error'>('success')
const alertMessage = ref('')

// Role switcher functions
const switchToAdmin = () => {
    showRoleModal.value = true
}

const switchToUser = () => {
    currentRole.value = 'User'
}

const confirmAdminSwitch = () => {
    router.visit('/dashboard')
}

const closeRoleModal = () => {
    showRoleModal.value = false
}

// Navigation
const redirectToRequest = () => {
    router.visit('/user/request')
}

// Statistics
const totalRequests = computed(() => props.requests.length)
const pendingRequests = computed(() => props.requests.filter(r => r.status === 'pending').length)
const approvedRequests = computed(() => props.requests.filter(r => r.status === 'approved').length)
const rejectedRequests = computed(() => props.requests.filter(r => r.status === 'rejected').length)

// Status labels
const getStatusLabel = (status: string): string => {
    const labels: Record<string, string> = {
        pending: 'Menunggu',
        approved: 'Disetujui',
        rejected: 'Ditolak',
        cancelled: 'Dibatalkan'
    }
    return labels[status] || status
}

// Actions
const cancelRequest = (request: LeaveRequest) => {
    selectedRequest.value = request
    showCancelModal.value = true
}

const confirmCancel = () => {
    if (selectedRequest.value) {
        router.post(`/user/leave-requests/${selectedRequest.value.id}/cancel`, {}, {
            preserveState: true,
            preserveScroll: true,
            onSuccess: () => {
                showAlert.value = true
                alertType.value = 'success'
                alertMessage.value = 'Request berhasil dibatalkan'
                showCancelModal.value = false
                selectedRequest.value = null
                setTimeout(() => {
                    showAlert.value = false
                }, 5000)
            },
            onError: () => {
                showAlert.value = true
                alertType.value = 'error'
                alertMessage.value = 'Gagal membatalkan request'
                setTimeout(() => {
                    showAlert.value = false
                }, 5000)
            }
        })
    }
}

const closeCancelModal = () => {
    showCancelModal.value = false
    selectedRequest.value = null
}

const deleteRequest = (id: number) => {
    if (confirm('Yakin ingin menghapus permohonan ini? Tindakan ini tidak dapat dibatalkan.')) {
        router.delete(`/user/leave-requests/${id}`, {
            preserveState: true,
            preserveScroll: true,
            onSuccess: () => {
                showAlert.value = true
                alertType.value = 'success'
                alertMessage.value = 'Request berhasil dihapus'
                setTimeout(() => {
                    showAlert.value = false
                }, 5000)
            },
            onError: () => {
                showAlert.value = true
                alertType.value = 'error'
                alertMessage.value = 'Gagal menghapus request'
                setTimeout(() => {
                    showAlert.value = false
                }, 5000)
            }
        })
    }
}

const closeAlert = () => {
    showAlert.value = false
}
</script>
