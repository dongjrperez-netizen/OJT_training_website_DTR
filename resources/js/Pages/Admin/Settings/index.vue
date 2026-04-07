<script setup>
import { useForm, Head } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { ref, onMounted, watch } from 'vue';

const props = defineProps({
    ojttimelogs:    Object,
    officeLocation: Object,
});

const form = useForm({
    time_in:  '',
    time_out: '',
});

const showModal   = ref(false)
const modalMessage = ref('')

const submit = () => {
    form.post(route('settingsadmin.store'), {
        preserveScroll: true,
        onSuccess: () => {
            form.reset()
            modalMessage.value = 'Schedule has been updated successfully.'
            showModal.value = true
        },
    })
}

const submitLocation = () => {
    locationForm.post(route('settings.office-location.store'), {
        preserveScroll: true,
        onSuccess: () => {
            modalMessage.value = 'Office location has been saved successfully.'
            showModal.value = true
        },
    })
}

const searchQuery   = ref('')
const searchResults = ref([])
const searching     = ref(false)

const searchLocation = async () => {
    if (!searchQuery.value.trim()) return
    searching.value     = true
    searchResults.value = []

    try {
        const res = await fetch(
        `https://photon.komoot.io/api/?q=${encodeURIComponent(searchQuery.value)}&limit=7&lang=en&bbox=116.87,4.59,126.60,21.12`,
    )

        const geojson = await res.json()
        const features = geojson.features ?? []

        searchResults.value = features.map(f => ({
            place_id:     f.properties.osm_id ?? Math.random(),
            lat:          String(f.geometry.coordinates[1]),
            lon:          String(f.geometry.coordinates[0]),
            display_name: [
                f.properties.name,
                f.properties.street,
                f.properties.city,
                f.properties.state,
                f.properties.country,
            ].filter(Boolean).join(', '),
        }))

        if (searchResults.value.length === 0) {
            alert('No results found. Try a different search term.')
        }
    } catch (e) {
        alert('Search failed: ' + e.message)
    } finally {
        searching.value = false
    }
}

const selectResult = (result) => {
    const lat = parseFloat(result.lat)
    const lng = parseFloat(result.lon)
    locationForm.latitude  = parseFloat(lat.toFixed(8))
    locationForm.longitude = parseFloat(lng.toFixed(8))
    updateMarkerAndCircle(lat, lng)
    searchResults.value = []
    searchQuery.value   = result.display_name
}
// --- Office Location Form ---
const locationForm = useForm({
    office_name:    props.officeLocation?.office_name    ?? '',
    latitude:       props.officeLocation?.latitude       ?? null,
    longitude:      props.officeLocation?.longitude      ?? null,
    allowed_radius: props.officeLocation?.allowed_radius ?? 100,
});

const mapReady    = ref(false)
const locating    = ref(false)
let   leafletMap  = null
let   marker      = null
let   circle      = null

const formatTime = (time) => {
    if (!time) return '--:--';
    const [hours, minutes] = time.split(':');
    const h = hours % 12 || 12;
    const ampm = hours >= 12 ? 'PM' : 'AM';
    return `${h}:${minutes} ${ampm}`;
};

const formatDate = (dateString) => {
    if (!dateString) return 'Not set';
    return new Date(dateString).toLocaleDateString('en-US', {
        month: 'short', day: 'numeric', year: 'numeric'
    });
};

const loadLeaflet = () => {
    return new Promise((resolve) => {
        if (window.L) { resolve(); return; }

        const link = document.createElement('link')
        link.rel  = 'stylesheet'
        link.href = 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.css'
        document.head.appendChild(link)

        const script = document.createElement('script')
        script.src    = 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.js'
        script.onload = () => resolve()
        document.head.appendChild(script)
    })
}

const updateMarkerAndCircle = (lat, lng) => {
    if (!leafletMap) return

    if (marker) {
        marker.setLatLng([lat, lng])
    } else {
        marker = window.L.marker([lat, lng], { draggable: true })
            .addTo(leafletMap)
            .bindPopup('Office Location')
            .openPopup()

        marker.on('dragend', (e) => {
            const pos = e.target.getLatLng()
            locationForm.latitude  = parseFloat(pos.lat.toFixed(8))
            locationForm.longitude = parseFloat(pos.lng.toFixed(8))
            updateMarkerAndCircle(pos.lat, pos.lng)
        })
    }

    if (circle) {
        circle.setLatLng([lat, lng])
        circle.setRadius(locationForm.allowed_radius)
    } else {
        circle = window.L.circle([lat, lng], {
            radius:      locationForm.allowed_radius,
            color:       '#4f46e5',
            fillColor:   '#4f46e5',
            fillOpacity: 0.10,
            weight:      2,
        }).addTo(leafletMap)
    }

    leafletMap.setView([lat, lng], 17)
}

const initMap = async () => {
    await loadLeaflet()

    // Default center: Philippines
    const defaultLat = props.officeLocation?.latitude  ?? 12.8797
    const defaultLng = props.officeLocation?.longitude ?? 121.7740
    const defaultZoom = props.officeLocation ? 17 : 6

    leafletMap = window.L.map('office-map').setView([defaultLat, defaultLng], defaultZoom)

    window.L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors'
    }).addTo(leafletMap)

    // If existing location, show pin
    if (props.officeLocation) {
        updateMarkerAndCircle(props.officeLocation.latitude, props.officeLocation.longitude)
    }

    // Click on map to set location
    leafletMap.on('click', (e) => {
        locationForm.latitude  = parseFloat(e.latlng.lat.toFixed(8))
        locationForm.longitude = parseFloat(e.latlng.lng.toFixed(8))
        updateMarkerAndCircle(e.latlng.lat, e.latlng.lng)
    })

    mapReady.value = true
}

// Watch radius changes to update circle
watch(() => locationForm.allowed_radius, (val) => {
    if (circle) circle.setRadius(Number(val))
})

const useMyLocation = () => {
    locating.value = true
    navigator.geolocation.getCurrentPosition(
        (pos) => {
            locationForm.latitude  = parseFloat(pos.coords.latitude.toFixed(8))
            locationForm.longitude = parseFloat(pos.coords.longitude.toFixed(8))
            updateMarkerAndCircle(pos.coords.latitude, pos.coords.longitude)
            locating.value = false
        },
        () => {
            locating.value = false
            alert('Could not get your location. Please click on the map instead.')
        },
        { enableHighAccuracy: true }
    )
}



onMounted(() => initMap())
</script>

<template>
    <Head title="Settings" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Admin Settings</h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

                <!-- Time Settings -->
                <div class="p-6 bg-white border border-gray-200 rounded-2xl shadow-sm">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Set Default Schedule</h3>
                    <form @submit.prevent="submit" class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase">Time In</label>
                            <input v-model="form.time_in" type="time" class="mt-1 w-full border-gray-300 rounded-xl" required />
                            <p v-if="form.errors.time_in" class="text-red-500 text-xs mt-1">{{ form.errors.time_in }}</p>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase">Time Out</label>
                            <input v-model="form.time_out" type="time" class="mt-1 w-full border-gray-300 rounded-xl" required />
                            <p v-if="form.errors.time_out" class="text-red-500 text-xs mt-1">{{ form.errors.time_out }}</p>
                        </div>
                        <div class="md:col-span-2">
                            <button type="submit" :disabled="form.processing"
                                class="bg-orange-500 hover:bg-orange-600 text-white font-bold py-2 px-6 rounded-xl transition disabled:opacity-50">
                                {{ form.processing ? 'Saving...' : 'Update Schedule' }}
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Current Active Time Settings -->
                <div class="bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden">
                    <div class="px-6 py-4 bg-gray-50 border-b border-gray-200">
                        <h3 class="text-sm font-bold text-gray-700 uppercase">Current Active Schedule</h3>
                    </div>
                    <div v-if="ojttimelogs" class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-1">
                            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Time In</p>
                            <p class="text-lg font-black text-gray-900">{{ formatTime(ojttimelogs.time_in) }}</p>
                        </div>
                        <div class="space-y-1">
                            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Time Out</p>
                            <p class="text-lg font-black text-gray-900">{{ formatTime(ojttimelogs.time_out) }}</p>
                        </div>
                    </div>
                    <div v-else class="p-10 text-center text-gray-400 italic">
                        No schedule has been configured yet.
                    </div>
                </div>

                <!-- Office Location Settings -->
                <div class="bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden">
                    <div class="px-6 py-4 bg-gray-50 border-b border-gray-200 flex items-center justify-between">
                        <div>
                            <h3 class="text-sm font-bold text-gray-700 uppercase">Office Location & Attendance Range</h3>
                            <p class="text-xs text-gray-400 mt-0.5">Trainees must be within the set radius to clock in/out</p>
                        </div>
                        <span v-if="officeLocation"
                            class="text-[10px] font-black px-2 py-1 bg-green-100 text-green-700 rounded-full uppercase">
                            Active
                        </span>
                        <span v-else
                            class="text-[10px] font-black px-2 py-1 bg-yellow-100 text-yellow-700 rounded-full uppercase">
                            Not Set
        		        </span>
                    </div>

                    <div class="p-6 grid grid-cols-1 lg:grid-cols-12 gap-6">

                        <!-- Map -->
                    <div class="lg:col-span-8">
                        <div class="flex items-center justify-between mb-2">
                            <p class="text-xs font-bold text-gray-500 uppercase">Click on the map to set office location</p>
                            <button type="button" @click="useMyLocation"
                                :disabled="locating"
                                class="text-xs font-bold text-indigo-600 hover:text-indigo-800 flex items-center gap-1 disabled:opacity-50">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                                {{ locating ? 'Locating...' : 'Use My Location' }}
                            </button>
                        </div>

                        <!-- Search bar -->
                        <div class="relative mb-2">
                            <div class="flex gap-2">
                                <input v-model="searchQuery"
                                    type="text"
                                    placeholder="Search for a place... e.g. Maramag, Bukidnon"
                                    class="w-full border-gray-300 rounded-xl text-sm pr-10"
                                    @keydown.enter.prevent="searchLocation"
                                    @keydown.escape="searchResults = []" />
                                <button type="button" @click="searchLocation"
                                    :disabled="searching"
                                    class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-bold rounded-xl transition disabled:opacity-50 flex-shrink-0">
                                    {{ searching ? '...' : 'Search' }}
                                </button>
                            </div>

                            <!-- Dropdown results -->
                            <div v-if="searchResults.length"
                                class="absolute top-full left-0 right-0 mt-1 bg-white border border-gray-200 rounded-xl shadow-lg z-[1000] overflow-hidden">
                                <button v-for="result in searchResults" :key="result.place_id"
                                    type="button"
                                    @click="selectResult(result)"
                                    class="w-full text-left px-4 py-3 text-sm hover:bg-indigo-50 transition border-b border-gray-100 last:border-0">
                                    <p class="font-semibold text-gray-800 truncate">{{ result.display_name.split(',')[0] }}</p>
                                    <p class="text-xs text-gray-400 truncate">{{ result.display_name }}</p>
                                </button>
                            </div>

                            <!-- No results -->
                            <div v-if="searchResults.length === 0 && searchQuery && !searching"
                                class="hidden">
                            </div>
                        </div>

                        <div id="office-map" class="w-full h-[500px] rounded-xl border border-gray-200 overflow-hidden z-0"></div>
                        <p class="text-[11px] text-gray-400 mt-1.5">
                            The blue circle shows the allowed clock-in radius. Drag the pin to reposition.
                        </p>
                    </div>
                        <!-- Form -->
                        <div class="lg:col-span-4 space-y-4">
                            <div>
                                <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Office Name</label>
                                <input v-model="locationForm.office_name" type="text"
                                    placeholder="e.g. Main Office"
                                    class="w-full border-gray-300 rounded-xl text-sm" />
                                <div v-if="locationForm.errors.office_name" class="text-red-500 text-xs mt-1">
                                    {{ locationForm.errors.office_name }}
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Latitude</label>
                                <input v-model="locationForm.latitude" type="number" step="0.00000001" readonly
                                    placeholder="Click on map"
                                    class="w-full border-gray-300 rounded-xl text-sm bg-gray-50 cursor-not-allowed" />
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Longitude</label>
                                <input v-model="locationForm.longitude" type="number" step="0.00000001" readonly
                                    placeholder="Click on map"
                                    class="w-full border-gray-300 rounded-xl text-sm bg-gray-50 cursor-not-allowed" />
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-gray-500 uppercase mb-1">
                                    Allowed Radius — {{ locationForm.allowed_radius }}m
                                </label>
                                <input v-model="locationForm.allowed_radius" type="range"
                                    min="10" max="1000" step="10"
                                    class="w-full accent-indigo-600" />
                                <div class="flex justify-between text-[10px] text-gray-400 mt-0.5">
                                    <span>10m</span>
                                    <span>500m</span>
                                    <span>1000m</span>
                                </div>
                            </div>

                            <!-- Current saved info -->
                            <div v-if="officeLocation" class="bg-indigo-50 rounded-xl p-3 space-y-1">
                                <p class="text-[10px] font-black text-indigo-400 uppercase tracking-widest">Currently Saved</p>
                                <p class="text-sm font-bold text-indigo-800">{{ officeLocation.office_name }}</p>
                                <p class="text-xs text-indigo-600">{{ officeLocation.latitude }}, {{ officeLocation.longitude }}</p>
                                <p class="text-xs text-indigo-600">Radius: {{ officeLocation.allowed_radius }}m</p>
                            </div>

                            <button type="button" @click="submitLocation"
                                :disabled="locationForm.processing || !locationForm.latitude"
                                class="w-full py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-xl text-sm transition disabled:opacity-50">
                                {{ locationForm.processing ? 'Saving...' : '💾 Save Office Location' }}
                            </button>

                            <p v-if="!locationForm.latitude" class="text-[11px] text-gray-400 text-center">
                                Click on the map to set a location first
                            </p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </AuthenticatedLayout>

    <!-- Success Modal -->
    <Teleport to="body">
        <div v-if="showModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 backdrop-blur-sm">
            <div class="bg-white rounded-3xl shadow-2xl w-full max-w-sm p-8 text-center">
                <div class="w-20 h-20 rounded-full bg-green-100 flex items-center justify-center mx-auto mb-5">
                    <svg class="w-10 h-10 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
                <h2 class="text-xl font-extrabold text-gray-900 mb-2">Saved!</h2>
                <p class="text-gray-500 text-sm mb-6">{{ modalMessage }}</p>
                <button @click="showModal = false"
                    class="w-full py-3 bg-orange-500 hover:bg-orange-600 text-white font-bold rounded-xl transition active:scale-95">
                    OK
                </button>
            </div>
        </div>
    </Teleport>
</template>