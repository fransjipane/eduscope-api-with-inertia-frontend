<template>

    <Head title="Niewsbrief" />

    <section class="newsletter">

        <h1>Blijf op de hoogte met de <em><span>Edu</span><span>scope</span></em> nieuwsbrief</h1>
        <p>Mis geen enkel leermoment. Onze wekelijkse nieuwsbrief zit boordevol praktische tips, studie-inzichten en
            updates uit de opleiding.</p>
        <div class="call-to-action">
            <p>Meld je nu gratis aan en sluit je aan bij onze <em>community van {{ subscribers * 100 }}+ leden</em>.</p>
            <p>👇</p>
        </div>
        <form @submit.prevent="trySubscribe" novalidate>
            <SuccesAlert v-if="page.props.flash.success">{{ page.props.flash.success }}</SuccesAlert>
            <ErrorAlert v-if="errors.email">{{ errors.email }}</ErrorAlert>
            <FormField class="single-input" v-model="email" :type="'email'" :label="'E-mail'" :required="true"
                :id="'email'" :error="emailError">
            </FormField>
            <button type="submit">Abonneren</button>
        </form>
    </section>
</template>

<script setup>
import {computed, reactive, ref} from 'vue';
import ErrorAlert from '../components/atoms/ErrorAlert.vue'
import SuccesAlert from '../components/atoms/SuccesAlert.vue'
import FormField from '../components/molecules/FormField.vue';
import { router } from '@inertiajs/vue3';
import { usePage } from '@inertiajs/vue3'

defineProps({
    subscribers: Number,
    errors: Object,
})

const page = usePage()
const submitted = ref(false)
const emailError = computed(() => {
    if (!submitted.value) return ''
    if (!email.value) return 'E-mail is verplicht en werd niet ingevuld.'
    return ''
})

const email = ref('')

const trySubscribe = () => {
    submitted.value = true
    if (emailError.value) return
    router.post('/nieuwsbrief', { email: email.value }, {
        onSuccess: () => {
            submitted.value = false
            email.value = '';
        }
    })
}

</script>

<style lang="scss" scoped>
figcaption {
    font-size: .8rem;
    font-weight: 300;
    color: var(--color-text-grey);
    text-align: left;
}

.newsletter {
    display: flex;
    flex-direction: column;
    text-align: center;
    color: var(--color-text-black);
    padding: min(4vw, 6rem);
    border-radius: var(--border-radius-card);
    box-shadow: 0 0 10px 0 rgba($color: #000000, $alpha: .3);

    h1 {
        margin: 3rem 0 2rem 0;
        font-size: clamp(1.4rem, 4vw, 1.9rem);
        line-height: 140%;
        font-weight: 600;
        color: var(--color-text-grey);
    }

    em {
        font-style: normal;

        span {
            font-weight: 800;

            &:first-child {
                color: var(--color-primary);
            }

            &:nth-child(2) {
                color: var(--color-accent);
            }
        }
    }

    h1,
    p:not(.subscriber-count) {
        padding: 0 min(5vw, 4rem);
        ;
    }

    .call-to-action {
        margin: 1rem;

        p {
            font-weight: 700;
            font-size: 1.1rem;


            em {
                color: var(--color-accent);
                font-weight: 700;
            }
        }

        p:last-child {
            animation: bounce .7s ease-in-out infinite;
            display: inline-block;
            /* Nodig om transform te laten werken */
        }
    }

    form {
        display: flex;
        flex-direction: column;
        text-align: left;
        gap: .7rem;



        button {
            width: fit-content;
            box-shadow: unset;
            margin-left: auto;
            border-radius: 30px;
            padding: .8rem 1.2rem;
        }
    }
}

@keyframes bounce {

    0%,
    100% {
        transform: translateY(0);
    }

    50% {
        transform: translateY(5px);
    }
}
</style>
