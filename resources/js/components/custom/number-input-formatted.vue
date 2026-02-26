<template>
  <input
      :value="displayValue"
      @input="onInput"
      @keydown="onlyNumber($event)"
      @keyup="emitUpdate"
      @click="$event.target.select()"
      type="text"
      class="db-field-control"
  />
</template>

<script>
export default {
  name: "NumberInputFormatted",
  props: {
    modelValue: {
      type: Number,
      required: true,
    },
    index: {
      type: Number,
      required: false,
    },
  },
  computed: {
    displayValue() {
      return this.modelValue.toLocaleString();
    },
  },
  methods: {
    onlyNumber(event) {
      const allowedKeys = ['Backspace', 'Delete', 'ArrowLeft', 'ArrowRight', 'Tab'];
      if (allowedKeys.includes(event.key)) return;
      if (!/^\d$/.test(event.key)) {
        event.preventDefault();
      }
    },
    onInput(event) {
      const numericValue = event.target.value.replace(/,/g, '');
      const valueToEmit = numericValue === '' ? 0 : Number(numericValue);
      this.$emit('update:modelValue', valueToEmit);
    },
    emitUpdate() {
      // emit only if index exists, otherwise skip
      if (this.index !== undefined) {
        this.$emit('updateQuantity', this.index);
      }
    }
  }
};
</script>
