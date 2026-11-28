<script setup>
defineOptions({ inheritAttrs: false })

defineProps({
	local: Boolean,
	state: String
})
</script>

<template>
	<div class="k-seo-license-field">
		<k-seo-license-banner v-if="state !== 'active'" :state="state" :local="local" />
	</div>
</template>

<style>
.k-column:has(> .k-fieldset .k-seo-license-field:empty) {
	display: none;
}
</style>
