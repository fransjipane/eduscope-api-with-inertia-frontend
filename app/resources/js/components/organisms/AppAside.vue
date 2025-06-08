<script setup>
import LeftArrow from '../icons/LeftArrow.vue';
import { Link } from '@inertiajs/vue3';
import IconGreater from '../icons/IconGreater.vue'
import IconLink from '../icons/IconLink.vue';

const props = defineProps({
    open: Boolean,
    categories: Array,
})

defineEmits(['close'])
</script>

<template>
    <Transition name="slide-left-right">
        <aside v-show="open" class="sidebar" id="sidebar-nav" role="navigation" aria-label="Hoofdnavigatie">
            <nav>
                <div class="close">
                    <button class="menu-button" @click="$emit('close')" aria-label="Navigatie sluiten">
                        <span class="visually-hidden">Sluiten</span>
                        <LeftArrow />
                    </button>
                </div>
                <h2>Rubrieken</h2>
                <ul>
                    <li>
                        <Link href="/" @click="$emit('close')" :class="{ 'active': $page.url === '/' }">
                        <span>Toon alles</span>
                        <IconGreater class="nav-icon"></IconGreater>
                        </Link>
                    </li>
                    <li v-for="category in categories" :key="category.id">
                        <Link :href="'/rubriek/' + category.id" @click="$emit('close')"
                            :class="{ 'active': $page.url === '/rubriek/' + category.id }">
                        <span>{{ category.title }}</span>
                        <IconGreater class="nav-icon"></IconGreater>
                        </Link>
                    </li>
                </ul>
                <a href="https://odisee.be/ELOICT" target="_blank" class="odisee button"><span>Ga naar Odisee</span>
                    <IconLink class="link" />
                </a>
            </nav>
        </aside>
    </Transition>
    <Transition name="fade">
        <span v-if="open" @click="$emit('close')" class="backdrop"></span>
    </Transition>
</template>

<style scoped lang="scss">
.sidebar {
    display: block;
    position: fixed;
    width: 80%;
    min-height: 100%;
    z-index: 1000;
    top: 0;
    left: 0;
    bottom: 0;
    right: 0;
    background-color: var(--color-background);
    padding: var(--container-padding);
    border-right: var(--border-grey-thin);

    h2 {
        color: var(--color-text-black);
        text-transform: uppercase;
        font-weight: 600;
        padding: .5rem 0;
        margin-bottom: .5rem;
    }

    .odisee {
        display: flex;
        flex-direction: row;
        justify-content: space-between;
        margin-top: 2rem;
        padding: 1rem;
        box-shadow: unset;

        .link {
            width: 1.2rem;
            height: auto;
        }

    }

    .close {
        margin-bottom: 1rem;
    }

    li {
        margin-bottom: .75rem;

        a {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: .75rem 1rem;
            border: 2px solid var(--color-primary);
            border-radius: 0px;

            span {
                font-weight: 600;
                color: var(--color-accent);
            }

            .nav-icon {
                width: 1.3rem;
                height: auto;
                color: var(--color-accent);
            }

            &.active:not(.button) {
                border-color: var(--color-accent);
                background-color: var(--color-accent);

                span {
                    color: var(--color-background);
                }


                .nav-icon {
                    width: 1.3rem;
                    height: auto;
                    color: var(--color-background);
                }

                &:hover {
                    background-color: var(--color-accent-focus);
                }
            }

            &:hover {
                background-color: var(--color-background-tint);
            }
        }
    }
}

@media (min-width: 60rem) {
    .sidebar {
        display: block !important;
        position: static;
        width: 100%;

        .close {
            display: none;
        }
    }

    .backdrop {
        display: none;
    }
}

.backdrop {
    content: '';
    position: fixed;
    top: 0;
    height: 100vh;
    width: 100vw;
    background: #000000;
    opacity: .4;
    z-index: 3;
}

// Transition
.fade-enter-active,
.fade-leave-active {
    transition: opacity 0.3s ease;
}

.fade-enter-from,
.fade-leave-to {
    opacity: 0;
}

.fade-enter-to,
.fade-leave-from {
    opacity: 0.4;
}

.slide-left-right-enter-active,
.slide-left-right-leave-active {
    transition: all 0.3s ease;
    overflow: hidden;
}

.slide-left-right-enter-from,
.slide-left-right-leave-to {
    transform: translateX(-100%);
    opacity: 0;
}

.slide-left-right-enter-to,
.slide-left-right-leave-from {
    transform: translateX(0);
    opacity: 1;
}
</style>
