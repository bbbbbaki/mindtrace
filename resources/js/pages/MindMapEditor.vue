<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import { computed, onBeforeUnmount, reactive, ref } from 'vue';

interface MindMapNode {
    id: number;
    title: string;
    description: string | null;
    x: number;
    y: number;
    color: string;
}

interface MindMapConnection {
    id: number;
    from: number;
    to: number;
}

interface MindMap {
    id: number;
    title: string;
    category: string;
    color: string;
    nodes: MindMapNode[];
    connections: MindMapConnection[];
}

const props = defineProps<{ map: MindMap }>();
const nodes = ref(props.map.nodes.map((node) => ({ ...node })));
const workspaceRef = ref<HTMLElement | null>(null);
const renameMode = ref(false);
const mapTitleDraft = ref(props.map.title);
const renameProcessing = ref(false);


function startRename() {
    mapTitleDraft.value = props.map.title;
    renameMode.value = true;
}

function cancelRename() {
    renameMode.value = false;
    mapTitleDraft.value = props.map.title;
}

function saveMapTitle() {
    const newTitle = mapTitleDraft.value.trim();

    if (!newTitle || renameProcessing.value) return;

    renameProcessing.value = true;

    const teamSlug = window.location.pathname.split('/')[1];

    router.patch(
        `/${teamSlug}/mind-maps/${props.map.id}`,
        { title: newTitle },
        {
            preserveScroll: true,
            onSuccess: () => {
                renameMode.value = false;
            },
            onFinish: () => {
                renameProcessing.value = false;
            },
        },
    );
}

const drag = reactive({
    nodeId: null as number | null,
    offsetX: 0,
    offsetY: 0,
});

const nodeById = computed(
    () => new Map(nodes.value.map((node) => [node.id, node])),
);

const validConnections = computed(() =>
    props.map.connections.filter(
        (connection) =>
            nodeById.value.has(connection.from) &&
            nodeById.value.has(connection.to),
    ),
);

const modalOpen = ref(false);
const title = ref('');
const description = ref('');
const color = ref('#9b7bff');
const processing = ref(false);
const editingNodeId = ref<number | null>(null);
const linkMode = ref(false);
const selectedNodeId = ref<number | null>(null);

function toggleLinkMode() {
    linkMode.value = !linkMode.value;
    selectedNodeId.value = null;
}

function handleNodePointerDown(event: PointerEvent, node: MindMapNode) {
    if (!linkMode.value) {
        startDrag(event, node);
        return;
    }
    event.preventDefault();
    event.stopPropagation();

    if (selectedNodeId.value === null) {
        selectedNodeId.value = node.id;
        return;
    }
    if (selectedNodeId.value === node.id) {
        selectedNodeId.value = null;
        return;
    }

    const teamSlug = window.location.pathname.split('/')[1];
    router.post(
        `/${teamSlug}/mind-maps/${props.map.id}/connections`,
        { from_node_id: selectedNodeId.value, to_node_id: node.id },
        {
            preserveScroll: true,
            onFinish: () => {
                selectedNodeId.value = null;
                linkMode.value = false;
            },
        },
    );
}

function deleteConnection(connection: MindMapConnection) {
    if (!window.confirm('Удалить эту связь?')) return;
    const teamSlug = window.location.pathname.split('/')[1];
    router.delete(
        `/${teamSlug}/mind-maps/${props.map.id}/connections/${connection.id}`,
        { preserveScroll: true },
    );
}

function openModal() {
    editingNodeId.value = null;
    title.value = '';
    description.value = '';
    color.value = '#9b7bff';
    modalOpen.value = true;
}

function openEditModal(node: MindMapNode) {
    if (linkMode.value) return;
    editingNodeId.value = node.id;
    title.value = node.title;
    description.value = node.description ?? '';
    color.value = node.color;
    modalOpen.value = true;
}

function closeModal() {
    modalOpen.value = false;
    editingNodeId.value = null;
}

function deleteNode(node: MindMapNode) {
    const confirmed = window.confirm(
        `Удалить мысль «${node.title}»? Это действие нельзя отменить.`,
    );
    if (!confirmed) return;

    const teamSlug = window.location.pathname.split('/')[1];
    router.delete(`/${teamSlug}/mind-maps/${props.map.id}/nodes/${node.id}`);
}

function submitNode() {
    if (!title.value.trim() || processing.value) return;
    processing.value = true;

    const teamSlug = window.location.pathname.split('/')[1];
    const payload = {
        title: title.value.trim(),
        description: description.value.trim(),
        color: color.value,
    };

    const options = {
        preserveScroll: true,
        onSuccess: () => {
            modalOpen.value = false;
            editingNodeId.value = null;
        },
        onFinish: () => {
            processing.value = false;
        },
    };

    if (editingNodeId.value !== null) {
        router.patch(
            `/${teamSlug}/mind-maps/${props.map.id}/nodes/${editingNodeId.value}`,
            payload,
            options,
        );
    } else {
        router.post(
            `/${teamSlug}/mind-maps/${props.map.id}/nodes`,
            payload,
            options,
        );
    }
}

function startDrag(event: PointerEvent, node: MindMapNode) {
    if (
        event.button !== 0 ||
        (event.target as HTMLElement).closest('.delete-node-button')
    ) return;
    const workspace = workspaceRef.value;
    if (!workspace) return;

    const rect = workspace.getBoundingClientRect();
    drag.nodeId = node.id;
    drag.offsetX = event.clientX - rect.left + workspace.scrollLeft - node.x;
    drag.offsetY = event.clientY - rect.top + workspace.scrollTop - node.y;
    (event.currentTarget as HTMLElement).setPointerCapture(event.pointerId);
}

function moveDrag(event: PointerEvent) {
    if (drag.nodeId === null || !workspaceRef.value) return;
    const workspace = workspaceRef.value;
    const rect = workspace.getBoundingClientRect();
    const node = nodes.value.find((item) => item.id === drag.nodeId);
    if (!node) return;

    node.x = Math.max(0, Math.min(5000, event.clientX - rect.left + workspace.scrollLeft - drag.offsetX));
    node.y = Math.max(0, Math.min(5000, event.clientY - rect.top + workspace.scrollTop - drag.offsetY));
}

function endDrag() {
    if (drag.nodeId === null) return;
    const node = nodes.value.find((item) => item.id === drag.nodeId);
    const teamSlug = window.location.pathname.split('/')[1];
    if (node) {
        router.patch(
            `/${teamSlug}/mind-maps/${props.map.id}/nodes/${node.id}`,
            { x: Math.round(node.x), y: Math.round(node.y) },
            { preserveScroll: true },
        );
    }
    drag.nodeId = null;
}

onBeforeUnmount(() => {
    drag.nodeId = null;
});
</script>

<template>
    <Head :title="`MINDTRACE — ${map.title}`" />

    <div class="editor">
        <header class="topbar">
            <a href="/dashboard" class="logo">
                <span class="logo-icon">✳</span>
                MINDTRACE
            </a>

            <div class="map-info">
    <span class="category">{{ map.category }}</span>

    <form
        v-if="renameMode"
        class="rename-form"
        @submit.prevent="saveMapTitle"
    >
        <input
            v-model="mapTitleDraft"
            class="rename-input"
            maxlength="255"
            aria-label="Название вселенной"
            autofocus
        />

        <button
            type="submit"
            class="rename-action"
            :disabled="!mapTitleDraft.trim() || renameProcessing"
            title="Сохранить"
        >
            ✓
        </button>

        <button
            type="button"
            class="rename-action"
            @click="cancelRename"
            title="Отмена"
        >
            ×
        </button>
    </form>

    <button
        v-else
        type="button"
        class="map-title-button"
        title="Нажми, чтобы переименовать"
        @click="startRename"
    >
        <h1>{{ map.title }}</h1>
        <span class="rename-hint">✎</span>
    </button>
</div>

            <div class="topbar-actions">
                <button class="link-button" :class="{ 'link-button-active': linkMode }" @click="toggleLinkMode">
                    {{ linkMode ? 'Отмена связи' : 'Связать мысли' }}
                </button>
                <button class="add-button" @click="openModal">
                    <span>＋</span>
                    Добавить мысль
                </button>
            </div>
        </header>

        <main
            ref="workspaceRef"
            class="workspace"
            @pointermove="moveDrag"
            @pointerup="endDrag"
            @pointercancel="endDrag"
        >
            <div class="stars"></div>

            <svg class="connections">
                <line
                    v-for="connection in validConnections"
                    :key="connection.id"
                    :x1="nodeById.get(connection.from)!.x + 90"
                    :y1="nodeById.get(connection.from)!.y + 35"
                    :x2="nodeById.get(connection.to)!.x + 90"
                    :y2="nodeById.get(connection.to)!.y + 35"
                    class="connection-line"
                    @click.stop="deleteConnection(connection)"
                />
            </svg>

            <div
    v-for="node in nodes"
    :key="node.id"
    class="thought-node"
    :class="{
        'link-mode-node': linkMode,
        'thought-node-selected': selectedNodeId === node.id,
    }"
    @pointerdown="handleNodePointerDown($event, node)"
    @dblclick.stop="openEditModal(node)"
    :style="{
        left: `${node.x}px`,
        top: `${node.y}px`,
        '--node-color': node.color,
    }"
>
    <button
        type="button"
        class="delete-node-button"
        aria-label="Удалить мысль"
        title="Удалить мысль"
        @click.stop="deleteNode(node)"
    >
        ×
    </button>

    
                <div class="node-star"></div>

                <div class="node-content">
                    <strong>{{ node.title }}</strong>
                    <p v-if="node.description">
                        {{ node.description }}
                    </p>
                </div>
            </div>

            <div v-if="nodes.length === 0" class="empty-state">
                <div class="empty-icon">✧</div>
                <h2>Здесь начинается твоя вселенная</h2>
                <p>Добавь первую мысль и построй свою карту идей</p>
                <button class="add-button" @click="openModal">
                    ＋ Создать первую мысль
                </button>
            </div>

            <div class="workspace-hint">
                MINDTRACE · ТВОЁ ПРОСТРАНСТВО ИДЕЙ
            </div>
            <div v-if="linkMode" class="link-hint">
                Выбери первую, затем вторую мысль
            </div>
        </main>

        <!-- Окно создания и редактирования мысли -->
        <div v-if="modalOpen" class="modal-overlay" @click.self="closeModal">
            <div class="modal">
                <button class="close-button" @click="closeModal">×</button>

                <div class="modal-icon">✧</div>
                <h2>{{ editingNodeId !== null ? 'Редактировать мысль' : 'Новая мысль' }}</h2>
                <p class="modal-subtitle">
                    {{ editingNodeId !== null ? 'Измени детали этой мысли' : 'Добавь новую звезду в свою вселенную' }}
                </p>

                <form @submit.prevent="submitNode">
                    <label for="node-title">Название мысли</label>
                    <input
                        id="node-title"
                        v-model="title"
                        maxlength="255"
                        placeholder="Например: Изучить Laravel"
                        required
                        autofocus
                    />

                    <label for="node-description">Описание</label>
                    <textarea
                        id="node-description"
                        v-model="description"
                        maxlength="5000"
                        placeholder="Расскажи подробнее..."
                        rows="4"
                    />

                    <label for="node-color">Цвет звезды</label>
                    <div class="color-picker">
                        <input
                            id="node-color"
                            v-model="color"
                            type="color"
                        />
                        <span>{{ color }}</span>
                    </div>

                    <div class="modal-actions">
                        <button
                            type="button"
                            class="cancel-button"
                            @click="closeModal"
                        >
                            Отмена
                        </button>

                        <button
                            type="submit"
                            class="add-button submit-button"
                            :disabled="!title.trim() || processing"
                        >
                            {{ processing ? 'Сохраняем...' : (editingNodeId !== null ? 'Сохранить изменения' : 'Создать мысль') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</template>

<style scoped>


.editor {
    min-height: 100vh;
    overflow: hidden;
    background: #080914;
    color: #f4f1ff;
    font-family: Inter, sans-serif;
}

.topbar {
    height: 82px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 34px;
    background: rgba(13, 14, 30, .95);
    border-bottom: 1px solid rgba(160, 140, 255, .12);
    position: relative;
    z-index: 5;
}

.logo {
    color: #fff;
    text-decoration: none;
    font-weight: 800;
    letter-spacing: 2px;
    font-size: 17px;
}

.logo-icon {
    color: #a78bfa;
    margin-right: 8px;
    font-size: 23px;
}

.map-info {
    text-align: center;
}

.map-info h1 {
    font-size: 17px;
    margin: 3px 0 0;
    font-weight: 600;
}

.category {
    color: #a78bfa;
    font-size: 10px;
    text-transform: uppercase;
    letter-spacing: 2px;
}

.add-button {
    border: 1px solid rgba(167, 139, 250, .4);
    background: linear-gradient(135deg, #7653d9, #5435a8);
    color: white;
    border-radius: 10px;
    padding: 11px 17px;
    cursor: pointer;
    font-size: 13px;
    font-weight: 600;
    transition: .2s;
}

.add-button:hover {
    transform: translateY(-2px);
    box-shadow: 0 0 25px rgba(139, 92, 246, .35);
}

.add-button:disabled {
    opacity: .5;
    cursor: not-allowed;
    transform: none;
}

.add-button span {
    font-size: 18px;
    margin-right: 5px;
}

.workspace {
    position: relative;
    height: calc(100vh - 82px);
    min-height: 500px;
    overflow: auto;
    background:
        radial-gradient(ellipse at 50% 50%, rgba(57, 43, 112, .16), transparent 55%),
        #080914;
}

.stars {
    position: absolute;
    inset: 0;
    pointer-events: none;
    opacity: .45;
    background-image:
        radial-gradient(1px 1px at 20% 30%, white 100%, transparent),
        radial-gradient(1px 1px at 70% 60%, white 100%, transparent),
        radial-gradient(2px 2px at 45% 80%, #a78bfa 100%, transparent),
        radial-gradient(1px 1px at 85% 20%, white 100%, transparent);
    background-size: 180px 180px;
}

.connections {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    pointer-events: none;
    overflow: visible;
}

.connections line {
    stroke: rgba(167, 139, 250, .65);
    stroke-width: 2;
    filter: drop-shadow(0 0 5px #8b5cf6);
}

.connections .connection-line {
    pointer-events: stroke;
    cursor: pointer;
}

.topbar-actions {
    display: flex;
    align-items: center;
    gap: 10px;
}

.link-button {
    border: 1px solid rgba(167, 139, 250, .35);
    background: rgba(30, 27, 60, .8);
    color: #d9d0ff;
    border-radius: 10px;
    padding: 11px 15px;
    cursor: pointer;
    font-size: 13px;
    font-weight: 600;
}

.link-button-active {
    background: #7653d9;
    border-color: #a78bfa;
}

.link-hint {
    position: fixed;
    top: 100px;
    left: 50%;
    transform: translateX(-50%);
    z-index: 6;
    padding: 10px 16px;
    border: 1px solid rgba(167, 139, 250, .35);
    border-radius: 10px;
    background: rgba(20, 19, 42, .95);
    color: #d9d0ff;
    font-size: 12px;
    pointer-events: none;
}

.thought-node {
    position: absolute;
    cursor: grab;
    touch-action: none;
    user-select: none;
    display: flex;
    align-items: center;
    gap: 12px;
    min-width: 180px;
    max-width: 260px;
    padding: 13px 17px;
    border: 1px solid color-mix(in srgb, var(--node-color) 65%, transparent);
    border-radius: 14px;
    background: rgba(20, 19, 42, .94);
    box-shadow: 0 0 24px color-mix(in srgb, var(--node-color) 20%, transparent);
    z-index: 2;
}

.thought-node.link-mode-node {
    cursor: crosshair;
}

.thought-node-selected {
    outline: 2px solid #c4b5fd;
    outline-offset: 4px;
    box-shadow: 0 0 30px rgba(167, 139, 250, .6);
}

.thought-node:active {
    cursor: grabbing;
}

.node-star {
    width: 12px;
    height: 12px;
    flex-shrink: 0;
    border-radius: 50%;
    background: var(--node-color);
    box-shadow: 0 0 14px var(--node-color);
}

.node-content strong {
    font-size: 13px;
    font-weight: 600;
}

.node-content p {
    color: #9995b5;
    font-size: 11px;
    margin: 5px 0 0;
}

.empty-state {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    text-align: center;
    width: min(90%, 440px);
}

.empty-icon {
    font-size: 55px;
    color: #a78bfa;
    text-shadow: 0 0 35px #8b5cf6;
    margin-bottom: 15px;
}

.empty-state h2 {
    font-size: 21px;
    margin-bottom: 9px;
}

.empty-state p {
    color: #9692b0;
    font-size: 13px;
    margin-bottom: 23px;
}

.workspace-hint {
    position: fixed;
    bottom: 18px;
    left: 25px;
    color: #5d5979;
    font-size: 9px;
    letter-spacing: 2px;
}

.modal-overlay {
    position: fixed;
    inset: 0;
    z-index: 20;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
    background: rgba(3, 4, 14, .78);
    backdrop-filter: blur(10px);
}

.modal {
    position: relative;
    width: 100%;
    max-width: 440px;
    padding: 32px;
    border: 1px solid rgba(167, 139, 250, .25);
    border-radius: 20px;
    background: #111225;
    box-shadow: 0 20px 80px rgba(0, 0, 0, .5), 0 0 40px rgba(124, 58, 237, .12);
}

.close-button {
    position: absolute;
    top: 15px;
    right: 18px;
    border: 0;
    background: transparent;
    color: #9995b5;
    font-size: 26px;
    cursor: pointer;
}

.modal-icon {
    color: #a78bfa;
    font-size: 34px;
    text-align: center;
    text-shadow: 0 0 20px #8b5cf6;
}

.modal h2 {
    text-align: center;
    font-size: 22px;
    margin: 8px 0;
}

.modal-subtitle {
    text-align: center;
    color: #9995b5;
    font-size: 12px;
    margin-bottom: 25px;
}

.modal form label {
    display: block;
    color: #c8c3e0;
    font-size: 12px;
    margin: 16px 0 7px;
}

.modal input:not([type="color"]),
.modal textarea {
    width: 100%;
    border: 1px solid rgba(167, 139, 250, .2);
    border-radius: 9px;
    padding: 12px;
    color: white;
    background: #090b19;
    outline: none;
    font: inherit;
    font-size: 13px;
    resize: vertical;
}

.modal input:focus,
.modal textarea:focus {
    border-color: #9b7bff;
    box-shadow: 0 0 0 3px rgba(155, 123, 255, .1);
}

.modal input::placeholder,
.modal textarea::placeholder {
    color: #696681;
}

.color-picker {
    display: flex;
    align-items: center;
    gap: 12px;
    color: #aaa5c5;
    font-size: 12px;
}

.color-picker input {
    width: 42px;
    height: 32px;
    border: none;
    background: transparent;
    cursor: pointer;
}

.modal-actions {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    margin-top: 25px;
}

.cancel-button {
    border: 1px solid rgba(255, 255, 255, .12);
    border-radius: 9px;
    padding: 11px 17px;
    color: #c7c3dc;
    background: transparent;
    cursor: pointer;
}

.submit-button {
    padding: 11px 18px;
}

.delete-node-button {
    position: absolute;
    top: -8px;
    right: -8px;
    z-index: 10;
    width: 24px;
    height: 24px;
    display: grid;
    place-items: center;
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 50%;
    background: #241b3a;
    color: #fff;
    font-size: 18px;
    line-height: 1;
    cursor: pointer;
    opacity: 0;
    transition: opacity 0.2s, background 0.2s;
}

.thought-node:hover .delete-node-button {
    opacity: 1;
}

.delete-node-button:hover {
    background: #b83260;
}
.map-title-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    border: 0;
    padding: 0;
    background: transparent;
    color: inherit;
    cursor: pointer;
}

.rename-hint {
    color: #a78bfa;
    font-size: 13px;
    opacity: 0;
    transition: opacity 0.2s;
}

.map-title-button:hover .rename-hint {
    opacity: 1;
}

.rename-form {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 5px;
    margin-top: 3px;
}

.rename-input {
    width: 220px;
    max-width: 35vw;
    border: 1px solid rgba(167, 139, 250, .45);
    border-radius: 7px;
    padding: 5px 8px;
    background: #090b19;
    color: white;
    font: inherit;
    font-size: 14px;
    text-align: center;
    outline: none;
}

.rename-input:focus {
    border-color: #a78bfa;
}

.rename-action {
    border: 1px solid rgba(167, 139, 250, .3);
    border-radius: 7px;
    padding: 4px 8px;
    background: rgba(30, 27, 60, .8);
    color: #d9d0ff;
    cursor: pointer;
}

.rename-action:disabled {
    opacity: .5;
    cursor: not-allowed;
}


@media (max-width: 650px) {
    .topbar {
        padding: 0 15px;
    }

    .logo {
        font-size: 13px;
    }

    .map-info h1 {
        font-size: 13px;
    }

    .topbar-actions {
        gap: 5px;
    }

    .link-button,
    .add-button {
        padding: 9px 8px;
        font-size: 10px;
    }

    .modal {
        padding: 25px 20px;
    }
}
</style>
