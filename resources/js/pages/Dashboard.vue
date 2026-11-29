<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import PendingInvitationsModal from '@/components/PendingInvitationsModal.vue';
import { dashboard } from '@/routes';
import type { DashboardInvitation, Team } from '@/types';

interface MindMap {
    id: number;
    title: string;
    category: string;
    nodes: number;
    updated: string;
    color: string;
}

const props = defineProps<{
    pendingInvitations?: DashboardInvitation[];
    maps?: MindMap[];
}>();

defineOptions({
    layout: (layoutProps: { currentTeam?: Team | null }) => ({
        breadcrumbs: [
            {
                title: 'Dashboard',
                href: layoutProps.currentTeam
                    ? dashboard(layoutProps.currentTeam.slug)
                    : '/',
            },
        ],
    }),
});

// Делаем свойства доступными непосредственно в шаблоне.
const maps = computed(() => props.maps ?? []);
const pendingInvitations = computed(
    () => props.pendingInvitations ?? [],
);

const search = ref('');
const selectedMap = ref<number | null>(null);

const filteredMaps = computed(() => {
    return maps.value.filter((map) =>
        map.title.toLowerCase().includes(search.value.toLowerCase()),
    );
});

function createMap() {
    const teamSlug = window.location.pathname.split('/')[1];

    router.post(`/${teamSlug}/mind-maps`, {
        title: 'Новая карта мыслей',
        category: 'Без категории',
        color: '#9b7bff',
    });
}

function selectMap(id: number) {
    const teamSlug = window.location.pathname.split('/')[1];

    router.visit(`/${teamSlug}/mind-maps/${id}`);
}
</script>

<template>
    <Head title="MINDTRACE — Пространство" />

    <PendingInvitationsModal
        v-if="pendingInvitations && pendingInvitations.length > 0"
        :invitations="pendingInvitations"
    />

    <div class="mindtrace">
        <div class="stars"></div>

        <main class="workspace">
            <header class="welcome-section">
                <div>
                    <div class="eyebrow">
                        <span class="status-dot"></span>
                        YOUR CREATIVE UNIVERSE
                    </div>

                    <h1>
                        Твоё пространство<span>.</span>
                    </h1>

                    <p class="subtitle">
                        Каждая мысль — новая звезда. Создавай связи,
                        исследуй идеи и строй собственную вселенную знаний.
                    </p>
                </div>

                <button class="create-button" @click="createMap">
                    <span class="plus">+</span>
                    Создать карту
                </button>
            </header>

            <section class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon purple">✦</div>
                    <div>
                        <div class="stat-value">{{ maps.length }}</div>
                        <div class="stat-label">Всего карт</div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon blue">⌘</div>
                    <div>
                        <div class="stat-value">
                            {{ maps.reduce((sum, map) => sum + map.nodes, 0) }}
                        </div>
                        <div class="stat-label">Всего мыслей</div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon pink">◈</div>
                    <div>
                        <div class="stat-value">∞</div>
                        <div class="stat-label">Возможностей</div>
                    </div>
                </div>
            </section>

            <section class="maps-section">
                <div class="section-heading">
                    <div>
                        <div class="section-eyebrow">YOUR COLLECTION</div>
                        <h2>Мои вселенные</h2>
                    </div>

                    <div class="search-box">
                        <span>⌕</span>
                        <input
                            v-model="search"
                            type="text"
                            placeholder="Найти карту..."
                        />
                    </div>
                </div>

                <div v-if="filteredMaps.length" class="maps-grid">
                    <button
                        v-for="map in filteredMaps"
                        :key="map.id"
                        class="map-card"
                        :class="{ selected: selectedMap === map.id }"
                        :style="{ '--accent': map.color }"
                        @click="selectMap(map.id)"
                    >
                        <div class="map-visual">
                            <div class="orbit orbit-one"></div>
                            <div class="orbit orbit-two"></div>
                            <div class="orbit orbit-three"></div>
                            <div class="planet"></div>
                            <div class="planet-small"></div>
                            <div class="planet-tiny"></div>
                            <div class="visual-label">MIND MAP</div>
                        </div>

                        <div class="map-info">
                            <div class="map-category">
                                <span></span>
                                {{ map.category }}
                            </div>

                            <h3>{{ map.title }}</h3>

                            <div class="map-meta">
                                <span>✦ {{ map.nodes }} мыслей</span>
                                <span>{{ map.updated }}</span>
                            </div>
                        </div>

                        <div class="card-arrow">↗</div>
                    </button>

                    <button class="add-card" @click="createMap">
                        <span class="add-icon">+</span>
                        <strong>Новая вселенная</strong>
                        <span>Начни исследовать новую идею</span>
                    </button>
                </div>

                <div v-else class="empty-state">
                    <div class="empty-icon">⌕</div>
                    <h3>Ничего не найдено</h3>
                    <p>Попробуй изменить поисковый запрос.</p>
                </div>
            </section>

            <footer class="workspace-footer">
                <span>MINDTRACE</span>
                <span>THINK BEYOND THE STARS ✦</span>
            </footer>
        </main>
    </div>
</template>

<style scoped>
.mindtrace {
    --bg: #080a14;
    --panel: rgba(19, 22, 40, 0.78);
    --border: rgba(151, 144, 207, 0.13);
    --muted: #8589a5;
    position: relative;
    min-height: 100%;
    overflow: hidden;
    color: #f4f2ff;
    background:
        radial-gradient(ellipse at 80% 0%, rgba(83, 53, 160, 0.17), transparent 38%),
        radial-gradient(ellipse at 0% 60%, rgba(35, 87, 155, 0.12), transparent 35%),
        var(--bg);
}

.stars {
    position: absolute;
    inset: 0;
    pointer-events: none;
    opacity: 0.35;
    background-image:
        radial-gradient(1px 1px at 10% 15%, white 50%, transparent 100%),
        radial-gradient(1px 1px at 35% 45%, white 50%, transparent 100%),
        radial-gradient(2px 2px at 75% 20%, white 50%, transparent 100%),
        radial-gradient(1px 1px at 90% 70%, white 50%, transparent 100%),
        radial-gradient(1px 1px at 55% 85%, white 50%, transparent 100%);
    background-size: 230px 190px;
}

.workspace {
    position: relative;
    z-index: 1;
    width: min(1200px, 100%);
    margin: 0 auto;
    padding: 58px 38px 24px;
}

.welcome-section {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 30px;
    margin-bottom: 42px;
}

.eyebrow,
.section-eyebrow {
    color: #a994ff;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 2.5px;
}

.eyebrow {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 18px;
}

.status-dot,
.map-category span {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: #8d73ff;
    box-shadow: 0 0 12px #8d73ff;
}

h1 {
    margin: 0;
    font-size: clamp(32px, 5vw, 48px);
    font-weight: 650;
    letter-spacing: -2px;
}

h1 > span {
    color: #a58aff;
}

.subtitle {
    max-width: 570px;
    margin-top: 14px;
    color: var(--muted);
    font-size: 14px;
    line-height: 1.8;
}

.create-button {
    display: flex;
    flex-shrink: 0;
    align-items: center;
    gap: 11px;
    padding: 13px 19px;
    border: 1px solid rgba(177, 151, 255, 0.45);
    border-radius: 12px;
    background: linear-gradient(120deg, #8061e9, #6545c5);
    color: white;
    font-size: 13px;
    font-weight: 650;
    box-shadow: 0 5px 30px rgba(115, 78, 222, 0.2);
    cursor: pointer;
    transition: 0.2s ease;
}

.create-button:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 35px rgba(115, 78, 222, 0.35);
}

.plus {
    font-size: 21px;
    line-height: 14px;
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 15px;
    margin-bottom: 55px;
}

.stat-card {
    display: flex;
    align-items: center;
    gap: 17px;
    padding: 21px;
    border: 1px solid var(--border);
    border-radius: 15px;
    background: var(--panel);
    backdrop-filter: blur(15px);
}

.stat-icon {
    display: grid;
    width: 43px;
    height: 43px;
    flex-shrink: 0;
    place-items: center;
    border-radius: 12px;
    font-size: 20px;
}

.purple {
    color: #b49aff;
    background: rgba(145, 105, 255, 0.15);
}

.blue {
    color: #68bdff;
    background: rgba(67, 158, 255, 0.13);
}

.pink {
    color: #f39bdb;
    background: rgba(232, 107, 199, 0.13);
}

.stat-value {
    font-size: 24px;
    font-weight: 650;
}

.stat-label {
    margin-top: 3px;
    color: var(--muted);
    font-size: 12px;
}

.section-heading {
    display: flex;
    justify-content: space-between;
    align-items: end;
    gap: 20px;
    margin-bottom: 23px;
}

.section-eyebrow {
    margin-bottom: 8px;
    color: #8589a5;
    font-size: 9px;
}

h2 {
    margin: 0;
    font-size: 23px;
    font-weight: 600;
    letter-spacing: -0.7px;
}

.search-box {
    display: flex;
    align-items: center;
    gap: 10px;
    width: 230px;
    padding: 10px 13px;
    border: 1px solid var(--border);
    border-radius: 10px;
    background: rgba(18, 20, 37, 0.8);
    color: #9b8bcf;
}

.search-box span {
    font-size: 20px;
}

.search-box input {
    width: 100%;
    border: 0;
    outline: none;
    background: transparent;
    color: white;
    font-size: 12px;
}

.search-box input::placeholder {
    color: #737791;
}

.maps-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 18px;
}

.map-card {
    position: relative;
    overflow: hidden;
    padding: 0;
    border: 1px solid var(--border);
    border-radius: 15px;
    background: rgba(18, 21, 39, 0.85);
    color: white;
    text-align: left;
    cursor: pointer;
    transition: 0.25s ease;
}

.map-card:hover,
.map-card.selected {
    transform: translateY(-4px);
    border-color: color-mix(in srgb, var(--accent), transparent 40%);
    box-shadow: 0 10px 35px rgba(0, 0, 0, 0.2);
}

.map-visual {
    position: relative;
    height: 155px;
    overflow: hidden;
    background:
        radial-gradient(ellipse at 50% 55%, color-mix(in srgb, var(--accent), transparent 83%), transparent 55%),
        linear-gradient(145deg, #171a32, #101322);
}

.orbit {
    position: absolute;
    top: 50%;
    left: 50%;
    width: 125px;
    height: 55px;
    border: 1px solid color-mix(in srgb, var(--accent), transparent 55%);
    border-radius: 50%;
    transform: translate(-50%, -50%) rotate(-28deg);
}

.orbit-two {
    width: 180px;
    height: 85px;
    transform: translate(-50%, -50%) rotate(35deg);
    opacity: 0.65;
}

.orbit-three {
    width: 235px;
    height: 110px;
    transform: translate(-50%, -50%) rotate(-10deg);
    opacity: 0.35;
}

.planet {
    position: absolute;
    top: 50%;
    left: 50%;
    width: 23px;
    height: 23px;
    border-radius: 50%;
    background: var(--accent);
    box-shadow: 0 0 22px var(--accent), 0 0 50px color-mix(in srgb, var(--accent), transparent 35%);
    transform: translate(-50%, -50%);
}

.planet-small,
.planet-tiny {
    position: absolute;
    top: 34%;
    left: 30%;
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: #e2d8ff;
    box-shadow: 0 0 12px var(--accent);
}

.planet-tiny {
    top: 68%;
    left: 72%;
    width: 5px;
    height: 5px;
    background: var(--accent);
}

.visual-label {
    position: absolute;
    right: 13px;
    bottom: 12px;
    color: rgba(214, 207, 255, 0.45);
    font-size: 8px;
    letter-spacing: 2px;
}

.map-info {
    padding: 18px;
}

.map-category {
    display: flex;
    align-items: center;
    gap: 8px;
    color: #9c9eb7;
    font-size: 10px;
}

.map-category span {
    width: 6px;
    height: 6px;
    background: var(--accent);
    box-shadow: 0 0 8px var(--accent);
}

.map-info h3 {
    overflow: hidden;
    margin: 12px 0 16px;
    font-size: 15px;
    font-weight: 600;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.map-meta {
    display: flex;
    justify-content: space-between;
    gap: 8px;
    color: #81849e;
    font-size: 10px;
}

.card-arrow {
    position: absolute;
    top: 170px;
    right: 17px;
    color: #a895ff;
    font-size: 18px;
}

.add-card {
    display: flex;
    min-height: 270px;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 10px;
    border: 1px dashed rgba(155, 137, 220, 0.3);
    border-radius: 15px;
    background: rgba(17, 19, 35, 0.4);
    color: white;
    cursor: pointer;
    transition: 0.2s ease;
}

.add-card:hover {
    border-color: #9b7bff;
    background: rgba(112, 82, 190, 0.08);
}

.add-icon {
    display: grid;
    width: 42px;
    height: 42px;
    margin-bottom: 5px;
    place-items: center;
    border: 1px solid rgba(167, 143, 255, 0.4);
    border-radius: 50%;
    color: #b49aff;
    font-size: 25px;
}

.add-card strong {
    font-size: 13px;
}

.add-card > span:last-child {
    color: var(--muted);
    font-size: 11px;
}

.empty-state {
    padding: 55px 20px;
    border: 1px dashed var(--border);
    border-radius: 15px;
    color: var(--muted);
    text-align: center;
}

.empty-icon {
    margin-bottom: 12px;
    color: #a58aff;
    font-size: 30px;
}

.empty-state h3 {
    margin: 0 0 8px;
    color: white;
}

.empty-state p {
    font-size: 12px;
}

.workspace-footer {
    display: flex;
    justify-content: space-between;
    gap: 15px;
    margin-top: 65px;
    padding: 20px 0;
    border-top: 1px solid var(--border);
    color: #656982;
    font-size: 9px;
    letter-spacing: 2px;
}

@media (max-width: 850px) {
    .maps-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .welcome-section {
        align-items: flex-start;
        flex-direction: column;
    }
}

@media (max-width: 600px) {
    .workspace {
        padding: 30px 17px 20px;
    }

    .stats-grid {
        grid-template-columns: 1fr;
        gap: 10px;
        margin-bottom: 38px;
    }

    .stat-card {
        padding: 15px;
    }

    .section-heading {
        align-items: flex-start;
        flex-direction: column;
    }

    .search-box {
        width: 100%;
    }

    .maps-grid {
        grid-template-columns: 1fr;
    }

    .workspace-footer {
        flex-direction: column;
    }
}
</style>
