<script setup lang="ts">
import FormField from "../components/molecules/FormField.vue";
import {computed, ref} from "vue";
import SuccesAlert from "../components/atoms/SuccesAlert.vue";
import ErrorAlert from "../components/atoms/ErrorAlert.vue";
import {router, usePage} from "@inertiajs/vue3";

const props = defineProps({
    errors: Object,
    token: String
})

const page = usePage()

const firstName = ref('')
const lastName = ref('')
const email = ref('')
const password = ref('')
const repeatPassword = ref('')
const user = computed(() => {return {
    first_name:  firstName.value,
    last_name: lastName.value,
    email: email.value,
    password: password.value,
    role: 'writer',
    token: props.token,
}})

const submitted = ref(false)

const firstNameError = computed(() => {
    if (!submitted.value) return ''
    if (!user.value.first_name) return 'Voornaam is verplicht en werd niet ingevuld'
    if (user.value.first_name.length < 3) return 'Voornaam moet minimaal 3 karakters lang zijn'
    return ''
})

const lastNameError = computed(() => {
    if (!submitted.value) return ''
    if (!user.value.last_name) return 'Naam is verplicht en werd niet ingevuld'
    if (user.value.last_name.length < 3) return 'Naam moet minimaal 3 karakters lang zijn'
    return ''
})

const emailRegex = /^\S+@\S+\.\S+$/
const emailError = computed(() => {
    if (!submitted.value) return ''
    if (!user.value.email) return 'E-mail is verplicht en werd niet ingevuld.'
    if (!emailRegex.test(user.value.email)) return 'Ongeldige e-mail.'
    return ''
})

const passwordError = computed(() => {
    if (!submitted.value) return ''
    if (!user.value.password) return 'Wachtwoord is verplicht en werd niet ingevuld.'
    return ''
})

const repeatPasswordError = computed(() => {
    if (!submitted.value) return ''
    if (password.value !== repeatPassword.value) return 'Wachtwoord komt niet overeen.'
    return ''
})

const register = () => {
    submitted.value = true
    if (firstNameError.value || lastNameError.value || emailError.value || passwordError.value ||repeatPasswordError.value) return
    router.post(`/registreer/${props.token}`, user.value, {
        onSuccess: () => {
            firstName.value = ''
            lastName.value = ''
            email.value = ''
            password.value = ''
            repeatPassword.value = ''
            submitted.value = false
        }
    })
}

</script>

<template>
    <Head title="Registreer als redacteur" />
    <h1>Registeer als redacteur</h1>
    <form @submit.prevent="register" novalidate>
        <SuccesAlert v-if="page.props.flash.success">{{ page.props.flash.success }}</SuccesAlert>
        <ErrorAlert v-if="errors.email">{{ errors.email }}</ErrorAlert>
        <FormField
            label="Voornaam"
            id="first_name"
            type="text"
            :required="true"
            :error="firstNameError"
            v-model="firstName"
        />
        <FormField
            label="Naam"
            id="last_name"
            type="text"
            :required="true"
            :error="lastNameError"
            v-model="lastName"
        />
        <FormField
            label="E-mail"
            id="writer-email"
            type="email"
            :required="true"
            :error="emailError"
            v-model="email"
        />
        <FormField
            label="Wachtwoord"
            id="password"
            type="password"
            :required="true"
            :error="passwordError"
            v-model="password"
        />
        <FormField
            label="Herhaal wachtwoord"
            id="repeat-password"
            type="password"
            :required="true"
            :error="repeatPasswordError"
            v-model="repeatPassword"
        />
        <button type="submit">Registreer</button>
    </form>
</template>

<style scoped lang="scss">

</style>
