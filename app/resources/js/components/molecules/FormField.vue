<script setup>

defineProps({
    id: String,
    label: String,
    type: String,
    required: Boolean
})

const model = defineModel()
</script>

<template>
    <div class="input">
        <label :for="id">
            <span class="field-label">{{ label }}</span>
        </label>
        <input v-model="model" :type="type" :id="id" :required="required">
    </div>


</template>

<style lang="scss" scoped>
.input {
    display: flex;
    flex-direction: column;
    width: 100%;
    gap: .5rem;
    margin-bottom: 1.5rem;
}

.single-input {
    margin: 0;
}

#email {
    padding-top: .8rem;
    padding-bottom: .8rem;
    font-size: 1.2rem;
    font-weight: 300;
    font-family: 'Roboto';
    font-style: normal;
}

.field-label {
    font-weight: 500;
}

span {
    display: block;
}
</style>
