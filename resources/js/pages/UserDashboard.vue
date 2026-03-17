<template>
    <Head title="User Dashboard" />

    <AppLayout :breadcrumbs="[]">
        <div class="min-h-screen bg-gray-50 space-y-6 p-6">
            <!-- Header -->
            <div class="flex items-start justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Dashboard User - Sisa Kuota Cuti</h1>
                    <p v-if="props.isAdminViewing" class="mt-1 text-sm text-yellow-600">
                        📋 Anda sedang melihat dashboard user: <strong>{{ props.viewingUser.name }}</strong> ({{ props.viewingUser.email }})
                    </p>
                    <p v-else class="mt-1 text-sm text-gray-500">Kelola kuota cuti dan ajukan permohonan cuti Anda.</p>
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
                    <span class="rounded border border-gray-200 bg-white px-2.5 py-1 text-xs font-medium text-gray-500">Periode {{ currentYear }}</span>
                </div>
            </div>

            <!-- Leave Balance Info Card -->
            <div class="overflow-hidden rounded-xl border border-gray-100 bg-white shadow-sm">
                <div class="border-b border-gray-100 px-5 py-4">
                    <h2 class="font-semibold text-gray-800">Informasi Kuota Cuti</h2>
                    <p class="mt-1 text-sm text-gray-500">
                        Periode: Tahun {{ currentYear }}, Keterangan: total_quota - used = remaining
                    </p>
                </div>
            </div>

            <!-- Leave Balance Progress Bars -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Annual Leave -->
                <div class="overflow-hidden rounded-xl border border-gray-100 bg-white shadow-sm">
                    <div class="p-5">
                        <div class="flex items-center mb-4">
                            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-orange-50">
                                <Calendar class="size-5 text-orange-500" />
                            </div>
                            <div class="ml-3">
                                <h3 class="font-semibold text-gray-800">Annual Leave</h3>
                                <p class="text-sm text-gray-500">Cuti Tahunan</p>
                            </div>
                        </div>

                        <div class="mb-3">
                            <div class="flex justify-between text-sm text-gray-600 mb-1">
                                <span>Terpakai {{ annualUsed }} hari</span>
                                <span>Sisa {{ annualRemaining }}/{{ annualTotal }} hari</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-3">
                                <div
                                    class="bg-orange-500 h-3 rounded-full transition-all duration-300"
                                    :style="{ width: ((annualTotal - annualRemaining) / annualTotal * 100) + '%' }"
                                ></div>
                            </div>
                        </div>

                        <div class="text-xs text-gray-500">
                            Progress: {{ Math.round((annualTotal - annualRemaining) / annualTotal * 100) }}% terpakai
                        </div>
                    </div>
                </div>

                <!-- Sick Leave -->
                <div class="overflow-hidden rounded-xl border border-gray-100 bg-white shadow-sm">
                    <div class="p-5">
                        <div class="flex items-center mb-4">
                            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-red-50">
                                <Heart class="size-5 text-red-500" />
                            </div>
                            <div class="ml-3">
                                <h3 class="font-semibold text-gray-800">Sick Leave</h3>
                                <p class="text-sm text-gray-500">Cuti Sakit</p>
                            </div>
                        </div>

                        <div class="mb-3">
                            <div class="flex justify-between text-sm text-gray-600 mb-1">
                                <span>Terpakai {{ sickUsed }} hari</span>
                                <span>Sisa {{ sickRemaining }}/{{ sickTotal }} hari</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-3">
                                <div
                                    class="bg-red-500 h-3 rounded-full transition-all duration-300"
                                    :style="{ width: ((sickTotal - sickRemaining) / sickTotal * 100) + '%' }"
                                ></div>
                            </div>
                        </div>

                        <div class="text-xs text-gray-500">
                            Progress: {{ Math.round((sickTotal - sickRemaining) / sickTotal * 100) }}% terpakai
                        </div>
                    </div>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="grid grid-cols-3 gap-4">
                <div class="flex items-center gap-4 rounded-xl border border-gray-100 bg-white p-5 shadow-sm">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-yellow-50">
                        <Clock class="size-6 text-yellow-500" />
                    </div>
                    <div>
                        <p class="text-3xl font-bold text-gray-900">{{ stats.pending }}</p>
                        <p class="text-sm text-gray-500">Permohonan diproses</p>
                    </div>
                </div>
                <div class="flex items-center gap-4 rounded-xl border border-gray-100 bg-white p-5 shadow-sm">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-green-50">
                        <CheckCircle class="size-6 text-green-500" />
                    </div>
                    <div>
                        <p class="text-3xl font-bold text-gray-900">{{ stats.approved }}</p>
                        <p class="text-sm text-gray-500">Disetujui</p>
                    </div>
                </div>
                <div class="flex items-center gap-4 rounded-xl border border-gray-100 bg-white p-5 shadow-sm">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-red-50">
                        <XCircle class="size-6 text-red-500" />
                    </div>
                    <div>
                        <p class="text-3xl font-bold text-gray-900">{{ stats.rejected }}</p>
                        <p class="text-sm text-gray-500">Ditolak</p>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <!-- <div class="overflow-hidden rounded-xl border border-gray-100 bg-white shadow-sm">
                <div class="border-b border-gray-100 px-5 py-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <h2 class="font-semibold text-gray-800">Aksi Cepat</h2>
                            <p class="mt-1 text-sm text-gray-500">Kelola permohonan cuti Anda</p>
                        </div>
                        <div class="flex items-center gap-3">
                            <button
                                @click="redirectToRequest"
                                class="flex items-center gap-2 rounded-lg bg-blue-500 px-4 py-2 text-sm font-semibold text-white transition-colors hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
                            >
                                <Plus class="size-4" />
                                Ajukan Cuti Baru
                            </button>
                            <button
                                @click="redirectToHistory"
                                class="flex items-center gap-2 rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
                            >
                                <FileText class="size-4" />
                                Lihat Riwayat
                            </button>
                        </div>
                    </div>
                </div>
                <div class="px-5 py-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div class="flex items-center gap-3">
                            <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-blue-50">
                                <BarChart3 class="size-4 text-blue-500" />
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-900">Sisa Kuota Total</p>
                                <p class="text-xs text-gray-500">{{ annualRemaining + sickRemaining }} hari tersisa</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-3">
                            <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-green-50">
                                <CheckCircle class="size-4 text-green-500" />
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-900">Status Terakhir</p>
                                <p class="text-xs text-gray-500">
                                    {{ stats.approved > 0 ? 'Approved' : stats.pending > 0 ? 'Pending' : 'Belum ada pengajuan' }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div> -->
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
    </AppLayout>
</template>

<script setup lang="ts">
import { computed, ref } from 'vue'
import { router, Head } from '@inertiajs/vue3'
import AppLayout from '@/layouts/AppLayout.vue'
import {
    Calendar,
    Heart,
    Clock,
    CheckCircle,
    XCircle,
    BarChart3,
    Plus,
    FileText
} from 'lucide-vue-next'

interface LeaveBalance {
    id: number
    name: string
    total_quota: number
    used: number
    remaining: number
}

interface Stats {
    total_requests: number
    pending_requests: number
    approved_requests: number
    rejected_requests: number
}

interface Props {
    leaveBalances: LeaveBalance[]
    stats: Stats
    viewingUser: { id: number; name: string; email: string }
    isAdminViewing: boolean
}

const props = defineProps<Props>()

const currentYear = new Date().getFullYear()

// Role switcher states
const currentRole = ref('User')
const showRoleModal = ref(false)

// Role switcher functions
const switchToAdmin = () => {
    showRoleModal.value = true
}

const switchToUser = () => {
    currentRole.value = 'User'
}

const confirmAdminSwitch = () => {
    // Redirect to admin dashboard
    router.visit('/dashboard')
}

const closeRoleModal = () => {
    showRoleModal.value = false
}

// Navigation functions
const redirectToRequest = () => {
    router.visit('/user/request')
}

const redirectToHistory = () => {
    router.visit('/user/history')
}

// Annual Leave
const annualLeave = computed(() =>
    props.leaveBalances.find(balance => balance.name === 'annual') ||
    { total_quota: 12, used: 0, remaining: 12 }
)

const annualTotal = computed(() => annualLeave.value.total_quota)
const annualUsed = computed(() => annualLeave.value.used)
const annualRemaining = computed(() => annualLeave.value.remaining)

// Sick Leave
const sickLeave = computed(() =>
    props.leaveBalances.find(balance => balance.name === 'sick') ||
    { total_quota: 6, used: 0, remaining: 6 }
)

const sickTotal = computed(() => sickLeave.value.total_quota)
const sickUsed = computed(() => sickLeave.value.used)
const sickRemaining = computed(() => sickLeave.value.remaining)

// Stats
const stats = computed(() => ({
    pending: props.stats.pending_requests,
    approved: props.stats.approved_requests,
    rejected: props.stats.rejected_requests || 0
}))
</script>