<template>

  <div>
    <input type="email" :value="value" @input="$emit('input', $event.target.value)" placeholder="Twój adres e-mail" class="form-control "
           v-bind:class="{ 'is-invalid': hasErrors }" id="email">
    <div v-if="hasErrors" class="invalid-feedback" v-html="errorContent"></div>
  </div>


</template>

<script>
export default {
  name: "NewsletterForm",
  props:['value','hasErrors','errorContent'],
  data() {
    return {
    }
  },

  components: {},
  mounted() {
  },

  methods: {

  },
}
</script>
