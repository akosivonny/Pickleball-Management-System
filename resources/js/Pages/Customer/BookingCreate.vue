<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3'
import { computed, ref, watch } from 'vue'

const props = defineProps({
    court: {
        type: Object,
        required: true,
    },
    bookings: {
        type: Array,
        default: () => [],
    },
})

const form = useForm({
    court_id: props.court.id,
    booking_date: '',
    start_time: '',
    end_time: '',
})

const today = new Date()
today.setHours(0, 0, 0, 0)

const dateString = (date) => {
    const year = date.getFullYear()
    const month = String(date.getMonth() + 1).padStart(2, '0')
    const day = String(date.getDate()).padStart(2, '0')
    return `${year}-${month}-${day}`
}

const minDate = dateString(today)

const calendarMonth = ref(
    new Date(today.getFullYear(), today.getMonth(), 1)
)

const openingTime = computed(() =>
    String(props.court.opening_time ?? '09:00:00').substring(0, 5)
)

const closingTime = computed(() =>
    String(props.court.closing_time ?? '22:00:00').substring(0, 5)
)

const monthLabel = computed(() =>
    calendarMonth.value.toLocaleDateString('en-US', {
        month: 'long',
        year: 'numeric',
    })
)

const calendarDays = computed(() => {
    const year = calendarMonth.value.getFullYear()
    const month = calendarMonth.value.getMonth()
    const firstDay = new Date(year, month, 1).getDay()
    const numberOfDays = new Date(year, month + 1, 0).getDate()

    const days = []

    for (let i = 0; i < firstDay; i++) {
        days.push(null)
    }

    for (let day = 1; day <= numberOfDays; day++) {
        days.push(dateString(new Date(year, month, day)))
    }

    return days
})

const previousMonth = () => {
    calendarMonth.value = new Date(
        calendarMonth.value.getFullYear(),
        calendarMonth.value.getMonth() - 1,
        1
    )
}

const nextMonth = () => {
    calendarMonth.value = new Date(
        calendarMonth.value.getFullYear(),
        calendarMonth.value.getMonth() + 1,
        1
    )
}

const isPastDate = (date) => date < minDate

const bookingsForDate = (date) =>
    props.bookings.filter((booking) =>
        booking.booking_date?.substring(0, 10) === date &&
        ['pending', 'approved', 'confirmed'].includes(booking.status)
    )

const bookedCount = (date) => bookingsForDate(date).length

const isFullyBooked = (date) => {
    const slots = timeSlots.value.filter((slot) => !slot.disabled)
    return slots.length > 0 &&
        slots.every((slot) => isSlotBooked(date, slot.start))
}

const selectDate = (date) => {
    if (!date || isPastDate(date)) return

    form.booking_date = date
    form.start_time = ''
    form.end_time = ''
}

const timeSlots = computed(() => {
    const slots = []
    const [openHour, openMinute] = openingTime.value.split(':').map(Number)
    const [closeHour, closeMinute] = closingTime.value.split(':').map(Number)

    let current = openHour * 60 + openMinute
    const closing = closeHour * 60 + closeMinute

    while (current + 60 <= closing) {
        const end = current + 60

        const startTime =
            `${String(Math.floor(current / 60)).padStart(2, '0')}:` +
            `${String(current % 60).padStart(2, '0')}`

        const endTime =
            `${String(Math.floor(end / 60)).padStart(2, '0')}:` +
            `${String(end % 60).padStart(2, '0')}`

        slots.push({
            start: startTime,
            end: endTime,
            label: formatTime(startTime),
            disabled: false,
        })

        current = end
    }

    return slots
})

function formatTime(time) {
    if (!time) return ''

    const [hour, minute] = time.split(':').map(Number)
    const date = new Date()
    date.setHours(hour, minute, 0, 0)

    return date.toLocaleTimeString('en-US', {
        hour: 'numeric',
        minute: '2-digit',
    })
}

const isSlotBooked = (date, startTime) => {
    const slotEndMinutes = toMinutes(startTime) + 60

    return bookingsForDate(date).some((booking) => {
        const start = toMinutes(String(booking.start_time).substring(0, 5))
        const end = toMinutes(String(booking.end_time).substring(0, 5))

        return start < slotEndMinutes && end > toMinutes(startTime)
    })
}

const availableSlots = computed(() => {
    if (!form.booking_date) return []

    return timeSlots.value.map((slot) => ({
        ...slot,
        disabled: isSlotBooked(form.booking_date, slot.start),
    }))
})

function toMinutes(time) {
    const [hour, minute] = time.split(':').map(Number)
    return hour * 60 + minute
}

const chooseSlot = (slot) => {
    if (slot.disabled) return

    form.start_time = slot.start
    form.end_time = slot.end
}

const duration = computed(() => {
    if (!form.start_time || !form.end_time) return 0

    return (
        toMinutes(form.end_time) - toMinutes(form.start_time)
    ) / 60
})

const totalAmount = computed(() =>
    duration.value * Number(props.court.hourly_rate)
)

const submit = () => {
    form.post('/bookings')
}

watch(calendarMonth, () => {
    // Keep the selected date when changing months.
})
</script>

<template>
    <Head title="Book a Court" />

    <div class="min-h-screen bg-gray-100 px-4 py-8 md:px-8">
        <div class="mx-auto max-w-6xl">
            <Link
                href="/customer/courts"
                class="mb-6 inline-flex items-center font-medium text-green-700 hover:underline"
            >
                &larr; Back to Available Courts
            </Link>

            <div class="overflow-hidden rounded-2xl bg-white shadow-lg">
                <header class="border-b border-gray-100 px-6 py-8 text-center md:px-10">
                    <div class="text-4xl text-green-700">▦</div>

                    <h1 class="mt-2 text-3xl font-bold text-green-800 md:text-4xl">
                        Book Your Court
                    </h1>

                    <p class="mt-2 text-gray-600">
                        Select a date and an available playing time.
                    </p>
                </header>

                <div class="grid gap-8 p-5 md:p-8 lg:grid-cols-[1.5fr_1fr]">
                    <section>
                        <div class="mb-6 rounded-xl bg-green-50 p-5">
                            <div class="flex flex-wrap items-start justify-between gap-3">
                                <div>
                                    <p class="text-sm font-medium text-green-700">
                                        Selected Court
                                    </p>

                                    <h2 class="mt-1 text-2xl font-bold text-green-950">
                                        {{ court.name }}
                                    </h2>

                                    <p class="mt-1 text-gray-600">
                                        Surface: {{ court.surface || 'Not specified' }}
                                    </p>
                                </div>

                                <div class="rounded-lg bg-white px-4 py-3 text-right shadow-sm">
                                    <p class="text-xl font-bold text-green-700">
                                        ₱{{ Number(court.hourly_rate).toFixed(2) }}
                                    </p>
                                    <p class="text-sm text-gray-500">per hour</p>
                                </div>
                            </div>

                            <p class="mt-4 text-sm text-gray-600">
                                Operating hours:
                                <strong>{{ formatTime(openingTime) }}</strong>
                                –
                                <strong>{{ formatTime(closingTime) }}</strong>
                            </p>
                        </div>

                        <div class="rounded-xl border border-gray-200 p-4 md:p-6">
                            <div class="mb-6 flex items-center justify-between gap-3">
                                <h2 class="text-xl font-bold text-gray-800">
                                    Choose a Date
                                </h2>

                                <div class="flex items-center gap-2">
                                    <button
                                        type="button"
                                        @click="previousMonth"
                                        :disabled="
                                            calendarMonth.getFullYear() === today.getFullYear() &&
                                            calendarMonth.getMonth() === today.getMonth()
                                        "
                                        class="rounded-lg bg-green-700 px-3 py-2 text-white hover:bg-green-800 disabled:opacity-30"
                                        aria-label="Previous month"
                                    >
                                        &lsaquo;
                                    </button>

                                    <button
                                        type="button"
                                        @click="nextMonth"
                                        class="rounded-lg bg-green-700 px-3 py-2 text-white hover:bg-green-800"
                                        aria-label="Next month"
                                    >
                                        &rsaquo;
                                    </button>
                                </div>
                            </div>

                            <h3 class="mb-5 text-lg font-semibold text-gray-700">
                                {{ monthLabel }}
                            </h3>

                            <div class="grid grid-cols-7 gap-2 text-center">
                                <div
                                    v-for="day in ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat']"
                                    :key="day"
                                    class="pb-2 text-xs font-semibold text-gray-500 sm:text-sm"
                                >
                                    {{ day }}
                                </div>

                                <div
                                    v-for="(date, index) in calendarDays"
                                    :key="date || `empty-${index}`"
                                    class="min-w-0"
                                >
                                    <button
                                        v-if="date"
                                        type="button"
                                        @click="selectDate(date)"
                                        :disabled="isPastDate(date)"
                                        :class="[
                                            'relative flex min-h-16 w-full flex-col items-center justify-center rounded-lg border p-1 transition sm:min-h-20',
                                            form.booking_date === date
                                                ? 'border-green-700 bg-green-700 text-white ring-2 ring-green-200'
                                                : isPastDate(date)
                                                    ? 'cursor-not-allowed border-gray-100 bg-gray-50 text-gray-300'
                                                    : isFullyBooked(date)
                                                        ? 'border-red-200 bg-red-50 text-red-700 hover:border-red-400'
                                                        : bookedCount(date) > 0
                                                            ? 'border-yellow-300 bg-yellow-50 text-gray-800 hover:border-yellow-500'
                                                            : 'border-gray-200 bg-white text-gray-800 hover:border-green-500 hover:bg-green-50',
                                        ]"
                                    >
                                        <span class="text-sm font-semibold sm:text-base">
                                            {{ Number(date.substring(8, 10)) }}
                                        </span>

                                        <span
                                            v-if="bookedCount(date) > 0"
                                            class="mt-1 text-[9px] leading-tight sm:text-[10px]"
                                        >
                                            {{ isFullyBooked(date) ? 'Full' : `${bookedCount(date)} booked` }}
                                        </span>
                                    </button>
                                </div>
                            </div>

                            <div class="mt-5 flex flex-wrap gap-4 text-xs text-gray-600 sm:text-sm">
                                <div class="flex items-center gap-2">
                                    <span class="h-3 w-3 rounded border border-gray-300 bg-white"></span>
                                    Available
                                </div>

                                <div class="flex items-center gap-2">
                                    <span class="h-3 w-3 rounded border border-yellow-300 bg-yellow-100"></span>
                                    Has bookings
                                </div>

                                <div class="flex items-center gap-2">
                                    <span class="h-3 w-3 rounded border border-red-200 bg-red-100"></span>
                                    Fully booked
                                </div>

                                <div class="flex items-center gap-2">
                                    <span class="h-3 w-3 rounded bg-green-700"></span>
                                    Selected
                                </div>
                            </div>
                        </div>

                        <div class="mt-6 rounded-xl border border-gray-200 p-5">
                            <h2 class="text-xl font-bold text-gray-800">
                                Available Time Slots
                            </h2>

                            <p class="mt-1 text-sm text-gray-500">
                                <template v-if="form.booking_date">
                                    {{ form.booking_date }}
                                </template>
                                <template v-else>
                                    Select a date on the calendar first.
                                </template>
                            </p>

                            <div
                                v-if="form.booking_date"
                                class="mt-4 grid grid-cols-2 gap-3 sm:grid-cols-3"
                            >
                                <button
                                    v-for="slot in availableSlots"
                                    :key="slot.start"
                                    type="button"
                                    :disabled="slot.disabled"
                                    @click="chooseSlot(slot)"
                                    :class="[
                                        'rounded-lg border px-3 py-3 text-sm font-semibold transition',
                                        form.start_time === slot.start
                                            ? 'border-green-700 bg-green-700 text-white'
                                            : slot.disabled
                                                ? 'cursor-not-allowed border-gray-200 bg-gray-100 text-gray-400 line-through'
                                                : 'border-green-200 bg-white text-green-800 hover:border-green-600 hover:bg-green-50',
                                    ]"
                                >
                                    {{ slot.label }}
                                    <span v-if="slot.disabled" class="mt-1 block text-xs no-underline">
                                        Booked
                                    </span>
                                </button>

                                <p
                                    v-if="availableSlots.length === 0"
                                    class="col-span-full rounded-lg bg-yellow-50 p-4 text-sm text-yellow-800"
                                >
                                    No full-hour time slots fit within this court's operating hours.
                                </p>
                            </div>
                        </div>
                    </section>

                    <aside>
                        <div class="sticky top-6 rounded-xl border border-gray-200 bg-white p-5 md:p-6">
                            <h2 class="text-xl font-bold text-gray-800">
                                Booking Summary
                            </h2>

                            <div class="mt-5 space-y-4">
                                <div>
                                    <p class="text-sm text-gray-500">Court</p>
                                    <p class="mt-1 font-semibold text-gray-800">
                                        {{ court.name }}
                                    </p>
                                </div>

                                <div>
                                    <p class="text-sm text-gray-500">Booking Date</p>
                                    <p class="mt-1 font-semibold text-gray-800">
                                        {{ form.booking_date || 'Not selected' }}
                                    </p>

                                    <p v-if="form.errors.booking_date" class="mt-1 text-sm text-red-600">
                                        {{ form.errors.booking_date }}
                                    </p>
                                </div>

                                <div>
                                    <p class="text-sm text-gray-500">Playing Time</p>
                                    <p class="mt-1 font-semibold text-gray-800">
                                        {{
                                            form.start_time && form.end_time
                                                ? `${formatTime(form.start_time)} – ${formatTime(form.end_time)}`
                                                : 'Select a time slot'
                                        }}
                                    </p>

                                    <p v-if="form.errors.start_time" class="mt-1 text-sm text-red-600">
                                        {{ form.errors.start_time }}
                                    </p>

                                    <p v-if="form.errors.end_time" class="mt-1 text-sm text-red-600">
                                        {{ form.errors.end_time }}
                                    </p>
                                </div>

                                <div class="border-t border-gray-200 pt-4">
                                    <div class="flex justify-between text-gray-600">
                                        <span>Duration</span>
                                        <span>{{ duration }} hour(s)</span>
                                    </div>

                                    <div class="mt-4 flex items-center justify-between gap-3">
                                        <span class="font-semibold text-gray-800">
                                            Estimated Total
                                        </span>

                                        <span class="text-2xl font-bold text-green-700">
                                            ₱{{ totalAmount.toFixed(2) }}
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <div
                                v-if="form.hasErrors"
                                class="mt-5 rounded-lg bg-red-50 p-3 text-sm text-red-700"
                            >
                                Please correct the booking errors before continuing.
                            </div>

                            <button
                                type="button"
                                @click="submit"
                                :disabled="
                                    form.processing ||
                                    !form.booking_date ||
                                    !form.start_time ||
                                    !form.end_time ||
                                    duration <= 0
                                "
                                class="mt-6 w-full rounded-lg bg-green-700 px-5 py-3 font-semibold text-white hover:bg-green-800 disabled:cursor-not-allowed disabled:opacity-50"
                            >
                                {{
                                    form.processing
                                        ? 'Submitting...'
                                        : 'Confirm Booking Request'
                                }}
                            </button>

                            <p class="mt-3 text-center text-xs text-gray-500">
                                Your reservation will be submitted for approval.
                            </p>
                        </div>
                    </aside>
                </div>
            </div>
        </div>
    </div>
</template>