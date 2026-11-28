<script setup>
import { usePanel, usePanelEvent } from "kirbyuse"
import { field } from "kirbyuse/props"
import { ref, computed, watch } from "vue"

defineOptions({ inheritAttrs: false })

const props = defineProps(field)

const panel = usePanel()

const data = ref(null)

const incorrectOrder = computed(() =>
	data.value?.some((item, index) => item.level > (data.value[index - 1]?.level ?? 0) + 1)
)

const multipleH1 = computed(() => data.value?.filter((item) => item.level === 1).length > 1)

const noH1 = computed(() => data.value?.filter((item) => item.level === 1).length === 0)

const load = async () => {
	const response = await panel.api.get(props.endpoints.field)
	data.value = response.headings
}

const itemInvalid = (item, index) => {
	if (item.level > (data.value[index - 1]?.level ?? 0) + 1) return true // wrong order
	if (item.level === 1 && data.value[index - 1]) return true // wrong order
	if (item.level === 1 && data.value.filter((item) => item.level === 1).length > 1) return true // multiple h1

	return false
}

load()
// the headings come from the unsaved changes, a new view state may change the model
usePanelEvent("content.save", load)
usePanelEvent("content.discard", load)
// publishing right after typing cancels the pending save, so `content.save` is not emitted
usePanelEvent("content.publish", load)
watch(() => panel.view.timestamp, load)
</script>

<template>
	<k-field
		v-if="data"
		:help="help"
		:input="false"
		:name="name"
		:type="type"
		class="k-heading-structure"
	>
		<template #header>
			<div class="k-field-header k-heading-structure__label k-label k-field-label">
				<k-icon type="headline" />
				<span class="k-label-text">{{ label }}</span>
			</div>
		</template>
		<k-box theme="white">
			<ol class="k-heading-structure__list">
				<li
					v-for="(item, index) in data"
					:key="index"
					:style="`z-index: ${data.length - index}`"
					:class="`k-heading-structure__item level-${item.level} ${
						itemInvalid(item, index) ? 'is-invalid' : ''
					}`"
				>
					<span class="k-heading-structure__item__level"> H{{ item.level }} </span>
					<span class="k-heading-structure__item__text">{{ item.text }}</span>
				</li>
			</ol>
		</k-box>
		<k-box v-if="incorrectOrder && !noH1" class="k-heading-structure__notice" theme="negative">
			<k-icon type="alert" />
			<k-text>{{ $t("seo.sections.headingStructure.errors.incorrectOrder") }}</k-text>
		</k-box>
		<k-box v-if="multipleH1" class="k-heading-structure__notice" theme="negative">
			<k-icon type="alert" />
			<k-text>{{ $t("seo.sections.headingStructure.errors.multipleH1") }}</k-text>
		</k-box>
		<k-box v-if="noH1" class="k-heading-structure__notice" theme="negative">
			<k-icon type="alert" />
			<k-text>{{ $t("seo.sections.headingStructure.errors.missingH1") }}</k-text>
		</k-box>
	</k-field>
</template>

<style>
.k-heading-structure__label {
	display: flex;
	align-items: center;
	justify-content: flex-start;
	gap: var(--spacing-2);

	> .k-icon {
		color: var(--color-gray-700);
	}

	> .k-loader {
		margin-left: auto;
		color: var(--color-gray-700);
	}
}

.k-heading-structure__notice {
	margin-top: var(--spacing-2);
	display: flex;
	align-items: flex-start;

	> .k-icon {
		margin-top: 0.125rem;
		margin-right: var(--spacing-1);
		color: var(--color-red-600);
	}
}

.k-heading-structure__list {
	overflow: hidden;
}

.k-heading-structure__item {
	position: relative;
	background: var(--theme-color-back);
	padding-block: 1px;
	display: flex;

	&.is-invalid {
		color: var(--color-red-600);
	}
}

.k-heading-structure__item__level {
	font-family: var(--font-mono);
	font-weight: 700;
	margin-right: var(--spacing-2);
}

.k-heading-structure__item__text {
	white-space: nowrap;
	text-overflow: ellipsis;
	overflow: hidden;
}

/* Level-specific styling */
.k-heading-structure__item.level-2 {
	margin-left: 0;
	padding-left: 1.6rem;

	&::before {
		content: "";
		position: absolute;
		top: calc(50% - 0.0625rem);
		left: 0.4rem;
		width: 0.8rem;
		height: 0.125rem;
		background-color: currentColor;
	}

	&::after {
		content: "";
		position: absolute;
		bottom: calc(50% - 0.0625rem);
		left: 0.4rem;
		height: 9999px;
		width: 0.125rem;
		background-color: currentColor;
	}
}

.k-heading-structure__item.level-3 {
	margin-left: 1.6rem;
	padding-left: 1.6rem;

	&::before {
		content: "";
		position: absolute;
		top: calc(50% - 0.0625rem);
		left: 0.4rem;
		width: 0.8rem;
		height: 0.125rem;
		background-color: currentColor;
	}

	&::after {
		content: "";
		position: absolute;
		bottom: calc(50% - 0.0625rem);
		left: 0.4rem;
		height: 9999px;
		width: 0.125rem;
		background-color: currentColor;
	}
}

.k-heading-structure__item.level-4 {
	margin-left: 3.2rem;
	padding-left: 1.6rem;

	&::before {
		content: "";
		position: absolute;
		top: calc(50% - 0.0625rem);
		left: 0.4rem;
		width: 0.8rem;
		height: 0.125rem;
		background-color: currentColor;
	}

	&::after {
		content: "";
		position: absolute;
		bottom: calc(50% - 0.0625rem);
		left: 0.4rem;
		height: 9999px;
		width: 0.125rem;
		background-color: currentColor;
	}
}

.k-heading-structure__item.level-5 {
	margin-left: 4.8rem;
	padding-left: 1.6rem;

	&::before {
		content: "";
		position: absolute;
		top: calc(50% - 0.0625rem);
		left: 0.4rem;
		width: 0.8rem;
		height: 0.125rem;
		background-color: currentColor;
	}

	&::after {
		content: "";
		position: absolute;
		bottom: calc(50% - 0.0625rem);
		left: 0.4rem;
		height: 9999px;
		width: 0.125rem;
		background-color: currentColor;
	}
}

.k-heading-structure__item.level-6 {
	margin-left: 6.4rem;
	padding-left: 1.6rem;

	&::before {
		content: "";
		position: absolute;
		top: calc(50% - 0.0625rem);
		left: 0.4rem;
		width: 0.8rem;
		height: 0.125rem;
		background-color: currentColor;
	}

	&::after {
		content: "";
		position: absolute;
		bottom: calc(50% - 0.0625rem);
		left: 0.4rem;
		height: 9999px;
		width: 0.125rem;
		background-color: currentColor;
	}
}
</style>
