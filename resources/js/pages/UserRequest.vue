<template>
    <Head title="Ajukan Cuti" />

    <AppLayout :breadcrumbs="[]">
        <div class="min-h-screen bg-gray-50 space-y-6 p-6">
            <!-- Header -->
            <div class="flex items-start justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Ajukan Permohonan Cuti</h1>
                    <p class="mt-1 text-sm text-gray-500">Isi form untuk mengajukan permohonan cuti baru.</p>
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
                    <span class="rounded border border-gray-200 bg-white px-2.5 py-1 text-xs font-medium text-gray-500">Form Pengajuan</span>
                </div>
            </div>

            <!-- Success/Error Messages -->
            <div v-if="$page.props.flash?.success" class="rounded-xl border border-green-200 bg-green-50 p-4">
                <p class="text-sm text-green-700">{{ $page.props.flash.success }}</p>
            </div>

            <div v-if="$page.props.flash?.pending_notice" class="rounded-xl border border-yellow-200 bg-yellow-50 p-4">
                <p class="text-sm text-yellow-700">{{ $page.props.flash.pending_notice }}</p>
            </div>

            <div v-if="error" class="rounded-xl border border-red-200 bg-red-50 p-4">
                <p class="text-sm text-red-700">{{ error }}</p>
            </div>

            <div v-if="$page.props.errors?.message" class="rounded-xl border border-red-200 bg-red-50 p-4">
                <p class="text-sm text-red-700">{{ $page.props.errors.message }}</p>
            </div>

            <!-- Form Pengajuan Cuti -->
            <div class="overflow-hidden rounded-xl border border-gray-100 bg-white shadow-sm">
                <div class="border-b border-gray-100 px-5 py-4">
                    <h2 class="font-semibold text-gray-800">Form Pengajuan Cuti</h2>
                    <p class="mt-1 text-sm text-gray-500">Lengkapi informasi berikut untuk mengajukan cuti</p>
                </div>

                <div class="p-6">
                    <form @submit.prevent="submitRequest" class="space-y-6">
                        <!-- Jenis Cuti -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Jenis Cuti</label>
                            <select
                                v-model="form.leave_type_id"
                                @change="calculateBalance"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white text-gray-900"
                                required
                            >
                                <option value="">Pilih jenis cuti</option>
                                <option v-for="type in leaveTypes" :key="type.id" :value="type.id">
                                    {{ getLeaveTypeLabel(type) }}
                                </option>
                            </select>
                        </div>

                        <!-- Tanggal -->
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Mulai</label>
                                <input
                                    v-model="form.start_date"
                                    @change="calculateDays"
                                    type="date"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-gray-900"
                                    required
                                />
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Selesai</label>
                                <input
                                    v-model="form.end_date"
                                    @change="calculateDays"
                                    type="date"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-gray-900"
                                    required
                                />
                            </div>
                        </div>

                        <!-- Info Total Hari dan Balance -->
                        <div v-if="totalDays > 0" class="rounded-lg border-2 border-blue-200 bg-blue-50 p-4">
                            <div class="flex items-center gap-2 mb-2">
                                <Calendar class="size-5 text-blue-600" />
                                <h3 class="font-semibold text-blue-800">Informasi Pengajuan</h3>
                            </div>
                            <p class="text-sm text-blue-800">
                                📅 <strong>Total: {{ totalDays }} hari</strong>
                                <span v-if="form.start_date && form.end_date">
                                    ({{ formatDate(form.start_date) }} - {{ formatDate(form.end_date) }})
                                </span>
                            </p>
                            <p v-if="remainingBalance !== null" class="text-sm text-blue-700 mt-1">
                                Sisa balance setelah approved: <strong>{{ currentBalance || 0 }} → {{ remainingBalance }} hari</strong>
                            </p>
                        </div>

                        <div v-if="totalDays > 0 && !isQuotaSufficient" class="rounded-lg border border-red-200 bg-red-50 p-4">
                            <p class="text-sm font-medium text-red-700">
                                Kuota tidak cukup. Sisa {{ currentBalance ?? 0 }} hari, pengajuan {{ totalDays }} hari.
                            </p>
                        </div>

                        <!-- Alasan -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Alasan</label>
                            <textarea
                                v-model="form.reason"
                                rows="3"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 resize-none text-gray-900"
                                placeholder="Liburan keluarga ke Malang"
                                required
                            ></textarea>
                        </div>

                        <!-- Submit Button -->
                        <div class="flex items-center justify-between pt-4">
                            <button
                                type="button"
                                @click="redirectToQuota"
                                class="rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-50"
                            >
                                Kembali ke Dashboard
                            </button>
                            <button
                                type="submit"
                                :disabled="submitting || !canSubmit"
                                class="rounded-lg bg-blue-500 px-6 py-2 text-sm font-semibold text-white transition-colors hover:bg-blue-600 disabled:bg-gray-400 disabled:cursor-not-allowed"
                            >
                                {{ submitting ? 'Submitting...' : 'Submit Pengajuan' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Validasi yang Dicek -->
            <div class="overflow-hidden rounded-xl border border-gray-100 bg-white shadow-sm">
                <div class="border-b border-gray-100 px-5 py-4">
                    <h3 class="font-semibold text-gray-800">Validasi yang Dicek</h3>
                    <p class="mt-1 text-sm text-gray-500">Sistem akan memverifikasi hal-hal berikut sebelum menyimpan pengajuan</p>
                </div>
                <div class="p-5">
                    <div class="space-y-3">
                        <div class="flex items-center space-x-3">
                            <div class="flex h-6 w-6 items-center justify-center rounded-full bg-green-100">
                                <Check class="h-4 w-4 text-green-600" />
                            </div>
                            <span class="text-sm text-gray-700">Tanggal valid (start ≤ end, tidak di masa lalu)</span>
                        </div>
                        <div class="flex items-center space-x-3">
                            <div class="flex h-6 w-6 items-center justify-center rounded-full bg-green-100">
                                <Check class="h-4 w-4 text-green-600" />
                            </div>
                            <span class="text-sm text-gray-700">Kuota cukup (sisa balance > jumlah hari yang diajukan)</span>
                        </div>
                        <div class="flex items-center space-x-3">
                            <div class="flex h-6 w-6 items-center justify-center rounded-full bg-green-100">
                                <Check class="h-4 w-4 text-green-600" />
                            </div>
                            <span class="text-sm text-gray-700">Tidak ada overlap dengan request pending/approved</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contoh: Validasi Gagal -->
            <div class="overflow-hidden rounded-xl border border-gray-100 bg-white shadow-sm">
                <div class="border-b border-gray-100 px-5 py-4">
                    <h3 class="font-semibold text-red-600">Contoh: Validasi Gagal</h3>
                    <p class="mt-1 text-sm text-gray-500">Sistem akan menampilkan error jika ada masalah seperti berikut</p>
                </div>
                <div class="p-5">
                    <div class="space-y-3">
                        <div class="flex items-center space-x-3">
                            <div class="flex h-6 w-6 items-center justify-center rounded-full bg-green-100">
                                <Check class="h-4 w-4 text-green-600" />
                            </div>
                            <span class="text-sm text-gray-700">Tanggal valid</span>
                        </div>
                        <div class="flex items-center space-x-3">
                            <div class="flex h-6 w-6 items-center justify-center rounded-full bg-red-100">
                                <X class="h-4 w-4 text-red-600" />
                            </div>
                            <span class="text-sm text-red-600">Kuota tidak cukup — sisa 2 hari, mengajukan 5 hari</span>
                        </div>
                        <div class="flex items-center space-x-3">
                            <div class="flex h-6 w-6 items-center justify-center rounded-full bg-red-100">
                                <X class="h-4 w-4 text-red-600" />
                            </div>
                            <span class="text-sm text-red-600">Overlap terdeteksi — bentrok dengan request 18-20 Mar (pending)</span>
                        </div>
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
                                <Check class="h-5 w-5 text-blue-400" />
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
import { ref, computed, reactive, withDefaults } from 'vue'
import { Head, router } from '@inertiajs/vue3'
import api from '@/lib/axios'
import AppLayout from '@/layouts/AppLayout.vue'
import {
    Calendar,
    Plus,
    FileText,
    Check,
    X
} from 'lucide-vue-next'

interface LeaveType {
    id: number
    name: string
}

interface LeaveBalance {
    id: number
    name: string
    total_quota: number
    used: number
    remaining: number
}

interface Props {
    leaveTypes?: LeaveType[]
    leaveBalances?: LeaveBalance[]
}

const props = withDefaults(defineProps<Props>(), {
    leaveTypes: () => [],
    leaveBalances: () => []
})

console.log('Props received:', {
    leaveTypes: props.leaveTypes,
    leaveBalances: props.leaveBalances
})

const submitting = ref(false)
const error = ref<string | null>(null)

// Role switcher states
const currentRole = ref('User')
const showRoleModal = ref(false)

const form = reactive({
    leave_type_id: '',
    start_date: '',
    end_date: '',
    reason: ''
})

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

// Navigation functions
const redirectToQuota = () => {
    router.visit('/user/quota')
}

const redirectToHistory = () => {
    router.visit('/user/history')
}

// Calculate total days
const totalDays = computed(() => {
    if (!form.start_date || !form.end_date) return 0

    const start = new Date(form.start_date)
    const end = new Date(form.end_date)

    if (start > end) return 0

    const diffTime = Math.abs(end.getTime() - start.getTime())
    const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24)) + 1

    return diffDays
})

// Current balance for selected leave type
const currentBalance = computed(() => {
    if (!form.leave_type_id || !props.leaveTypes?.length) return null

    const typeId = parseInt(form.leave_type_id)
    // Find the selected leave type first, then find balance by name
    const selectedType = props.leaveTypes.find(t => t.id === typeId)
    if (!selectedType || !props.leaveBalances?.length) return null

    const balance = props.leaveBalances.find(b => b.name === selectedType.name)
    return balance ? balance.remaining : null
})

// Remaining balance after approval
const remainingBalance = computed(() => {
    if (currentBalance.value === null || totalDays.value === 0) return null

    return Math.max(0, currentBalance.value - totalDays.value)
})

const isQuotaSufficient = computed(() => {
    if (currentBalance.value === null || totalDays.value === 0) return true
    return currentBalance.value >= totalDays.value
})

// Can submit validation - cukup field wajib terisi, balance check ada di server
const canSubmit = computed(() => {
    const result = form.leave_type_id &&
           form.start_date &&
           form.end_date &&
           form.reason.trim() &&
           totalDays.value > 0 &&
           isQuotaSufficient.value

    console.log('canSubmit check:', {
        leave_type_id: !!form.leave_type_id,
        start_date: !!form.start_date,
        end_date: !!form.end_date,
        reason: !!form.reason.trim(),
        totalDays: totalDays.value,
        result
    })

    return result
})

const calculateDays = () => {
    // This will trigger the computed property
}

const calculateBalance = () => {
    // This will trigger the computed properties
}

const getLeaveTypeLabel = (type: LeaveType) => {
    // Find balance by matching leave type name with balance name
    const balance = props.leaveBalances?.find(b => b.name === type.name)
    const remaining = balance ? balance.remaining : 0

    if (type.name === 'annual') {
        return `Annual Leave (sisa: ${remaining} hari)`
    } else if (type.name === 'sick') {
        return `Sick Leave (sisa: ${remaining} hari)`
    }

    return type.name
}

const formatDate = (dateString: string) => {
    if (!dateString) return ''

    const date = new Date(dateString)
    const day = date.getDate().toString().padStart(2, '0')
    const monthNames = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun',
                      'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec']
    const month = monthNames[date.getMonth()]
    const year = date.getFullYear()

    return `${day} ${month} ${year}`
}

const submitRequest = async () => {
    console.log('========== SUBMIT TRIGGERED ==========')
    console.log('canSubmit:', canSubmit.value)
    console.log('Form data:', form)
    console.log('currentBalance:', currentBalance.value)
    console.log('totalDays:', totalDays.value)
    console.log('isQuotaSufficient:', isQuotaSufficient.value)
    console.log('leaveTypes props:', props.leaveTypes)
    console.log('leaveBalances props:', props.leaveBalances)
    console.log('========== END DEBUG ==========')

    if (!canSubmit.value) {
        console.warn('❌ Cannot submit - validation failed')
        console.log('Details:', {
            leave_type_id: form.leave_type_id,
            start_date: form.start_date,
            end_date: form.end_date,
            reason: form.reason.trim(),
            totalDays: totalDays.value,
            isQuotaSufficient: isQuotaSufficient.value
        })
        return
    }

    submitting.value = true
    error.value = null
    console.log('✅ Submitting to /api/leave-request with data:', form)

    try {
        const response = await api.post('/leave-request', {
            leave_type_id: parseInt(form.leave_type_id),
            start_date: form.start_date,
            end_date: form.end_date,
            reason: form.reason
        })

        console.log('✅ Success:', response.data)

        // Reset form
        form.leave_type_id = ''
        form.start_date = ''
        form.end_date = ''
        form.reason = ''

        // Redirect to user history
        setTimeout(() => {
            window.location.href = '/user/history'
        }, 1000)
    } catch (err: any) {
        console.error('❌ Error submitting request:', err)
        error.value = err.response?.data?.message || 'Terjadi kesalahan saat mengajukan cuti'
        submitting.value = false
    }
}
</script>