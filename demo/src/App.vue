<script setup>
import { computed, ref } from 'vue';

const activePage = ref('overview');

const courts = [
    { name: 'Court 01', surface: 'Outdoor acrylic', status: 'Available', rate: 350 },
    { name: 'Court 02', surface: 'Outdoor acrylic', status: 'Available', rate: 350 },
    { name: 'Court 03', surface: 'Indoor sport tile', status: 'Available', rate: 450 },
    { name: 'Court 04', surface: 'Indoor sport tile', status: 'Maintenance', rate: 450 },
];

const activeTitle = computed(() => activePage.value === 'courts' ? 'Courts' : 'Overview');

function showPage(page) {
    activePage.value = page;
}
</script>

<template>
    <div class="app-shell">
        <aside class="sidebar">
            <a class="brand" href="#" @click.prevent="showPage('overview')">
                <span class="brand-mark" aria-hidden="true">
                    <svg viewBox="0 0 32 32" fill="none">
                        <path d="M5 5h22v22H5z" stroke="currentColor" stroke-width="1.5" />
                        <path d="M16 5v22M5 16h22" stroke="currentColor" stroke-width="1.5" />
                        <circle cx="16" cy="16" r="4" stroke="currentColor" stroke-width="1.5" />
                    </svg>
                </span>
                <span>
                    <strong>Pickleball Club</strong>
                    <small>Court management</small>
                </span>
            </a>

            <div class="nav-label">WORKSPACE</div>
            <nav class="navigation" aria-label="Preview navigation">
                <button
                    type="button"
                    class="nav-item"
                    :class="{ active: activePage === 'overview' }"
                    :aria-current="activePage === 'overview' ? 'page' : undefined"
                    @click="showPage('overview')"
                >
                    <span class="nav-icon" aria-hidden="true">⌂</span>
                    Overview
                </button>
                <button
                    type="button"
                    class="nav-item"
                    :class="{ active: activePage === 'courts' }"
                    :aria-current="activePage === 'courts' ? 'page' : undefined"
                    @click="showPage('courts')"
                >
                    <span class="nav-icon" aria-hidden="true">▦</span>
                    Courts
                </button>
            </nav>

            <div class="sidebar-spacer"></div>
            <div class="sidebar-note">
                <span class="note-dot"></span>
                Instructor preview
                <p>Read-only sample site. Booking and sign-in are not enabled.</p>
            </div>
            <div class="sidebar-footer">PICKLEBALL CLUB <span>·</span> PREVIEW</div>
        </aside>

        <main class="main-content">
            <header class="topbar">
                <div class="breadcrumb">Workspace <span>/</span> {{ activeTitle }}</div>
                <div class="preview-pill"><span></span> Read-only preview</div>
            </header>

            <div class="page-content">
                <div class="demo-banner">
                    <span class="banner-icon" aria-hidden="true">i</span>
                    <p><strong>Demo preview</strong> — all figures and court details shown here are sample data.</p>
                </div>

                <template v-if="activePage === 'overview'">
                    <section class="page-heading">
                        <div>
                            <p class="eyebrow">WELCOME TO YOUR CLUB</p>
                            <h1>Good day, Instructor</h1>
                            <p class="heading-copy">A quick look at the courts and facilities.</p>
                        </div>
                        <button class="secondary-button" type="button" @click="showPage('courts')">
                            Explore courts <span aria-hidden="true">→</span>
                        </button>
                    </section>

                    <section class="metrics" aria-label="Sample overview metrics">
                        <article class="metric-card">
                            <div class="metric-top"><span>Total courts</span><span class="metric-icon green">▦</span></div>
                            <strong>04</strong>
                            <small>Sample facility count</small>
                        </article>
                        <article class="metric-card">
                            <div class="metric-top"><span>Available</span><span class="metric-icon mint">✓</span></div>
                            <strong>03</strong>
                            <small>Shown for preview only</small>
                        </article>
                        <article class="metric-card">
                            <div class="metric-top"><span>Bookings</span><span class="metric-icon amber">◷</span></div>
                            <strong>—</strong>
                            <small>Booking is not enabled</small>
                        </article>
                    </section>

                    <section class="content-grid">
                        <article class="panel courts-panel">
                            <div class="panel-heading">
                                <div>
                                    <h2>Courts at a glance</h2>
                                    <p>Sample facility information</p>
                                </div>
                                <button class="text-button" type="button" @click="showPage('courts')">
                                    View all <span aria-hidden="true">→</span>
                                </button>
                            </div>
                            <div class="court-list">
                                <div v-for="court in courts.slice(0, 3)" :key="court.name" class="court-row">
                                    <div class="court-avatar" aria-hidden="true">C</div>
                                    <div class="court-info">
                                        <strong>{{ court.name }}</strong>
                                        <span>{{ court.surface }}</span>
                                    </div>
                                    <span class="status available">{{ court.status }}</span>
                                </div>
                            </div>
                        </article>

                        <article class="panel notice-panel">
                            <div class="notice-symbol" aria-hidden="true">✓</div>
                            <p class="eyebrow">PREVIEW MODE</p>
                            <h2>Explore the system</h2>
                            <p class="notice-copy">
                                This preview is for viewing only. Accounts, live availability, and court bookings are not connected.
                            </p>
                            <button class="primary-button" type="button" @click="showPage('courts')">
                                Browse sample courts
                            </button>
                        </article>
                    </section>

                    <section class="panel activity-panel">
                        <div class="panel-heading">
                            <div>
                                <h2>Recent activity</h2>
                                <p>Live booking activity is unavailable in this preview.</p>
                            </div>
                            <span class="sample-tag">SAMPLE SITE</span>
                        </div>
                        <div class="empty-state">
                            <span class="empty-icon" aria-hidden="true">◷</span>
                            <strong>No live bookings</strong>
                            <p>Booking features will be available when the full system is connected.</p>
                        </div>
                    </section>
                </template>

                <template v-else>
                    <section class="page-heading courts-heading">
                        <div>
                            <p class="eyebrow">FACILITY DIRECTORY</p>
                            <h1>Courts</h1>
                            <p class="heading-copy">Browse sample court details. Reservations are disabled in this preview.</p>
                        </div>
                        <span class="sample-tag">SAMPLE DATA</span>
                    </section>

                    <section class="court-grid" aria-label="Sample courts">
                        <article v-for="(court, index) in courts" :key="court.name" class="court-card">
                            <div class="court-illustration" :class="{ indoor: index > 1 }">
                                <div class="court-lines" aria-hidden="true">
                                    <span></span><span></span><span></span>
                                </div>
                                <span class="court-number">0{{ index + 1 }}</span>
                                <span class="status" :class="court.status === 'Available' ? 'available' : 'maintenance'">
                                    {{ court.status }}
                                </span>
                            </div>
                            <div class="court-card-body">
                                <div class="court-card-title">
                                    <div>
                                        <h2>{{ court.name }}</h2>
                                        <p>{{ court.surface }}</p>
                                    </div>
                                    <span class="court-rate">₱{{ court.rate }}<small> / hr</small></span>
                                </div>
                                <div class="court-card-footer">
                                    <span>Sample rate</span>
                                    <span class="disabled-label">Reservations unavailable</span>
                                </div>
                            </div>
                        </article>
                    </section>
                </template>

                <footer class="page-footer">
                    <span>Pickleball Club Management System</span>
                    <span>Instructor preview · Read-only</span>
                </footer>
            </div>
        </main>
    </div>
</template>
