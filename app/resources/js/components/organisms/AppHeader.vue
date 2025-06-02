<script setup>
import { Link } from '@inertiajs/vue3'
import IconSidebar from '../icons/IconSidebar.vue'


defineProps({
    menuOpen: Boolean,
})

defineEmits(['toggle-menu'])

</script>

<template>
    <header>
        <a class="skiplink" href="#main">Naar hoofdinhoud</a>
        <div class="container header-container">
            <div>
                <button class="menu-button" @click="$emit('toggle-menu')" aria-label="Navigatiemenu openen of sluiten"
                    :aria-expanded="menuOpen" aria-controls="sidebar-nav">
                    <span class="visually-hidden">Menu</span>
                    <IconSidebar />
                </button>
            </div>
            <div>
                <Link href="/">
                <img class="logo" src="../../../img/eduscope.png" alt="Eduscope Logo">
                <span class="visually-hidden">Home</span>
                </Link>
            </div>
            <div>
                <Link class="button" href="/nieuwsbrief">Nieuwsbrief</Link>
            </div>
        </div>
    </header>
</template>

<style lang="scss" scoped>
header {
    border-bottom: var(--border-grey-thin);
    position: sticky;
    top: 0;
    z-index: 1001;
    background-color: var(--color-background);

    .header-container {
        display: flex;
        height: 4rem;
        align-items: center;
        justify-content: center;

        a {
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: unset;

            img {
                width: auto;
                height: 2rem;
                object-fit: contain;
            }
        }

        div {
            flex: 1;
            display: flex;

            &:nth-child(2) {
                justify-content: center;
            }

            &:nth-child(3) {
                justify-content: end;
            }
        }
    }
}

@media (min-width: 60rem) {
    header .menu-button {
        display: none;
    }
}
</style>
