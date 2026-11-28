<script setup>
import { usePanel, usePanelEvent } from "kirbyuse"
import { field } from "kirbyuse/props"
import { ref, watch, computed } from "vue"

import FacebookPreview from "../components/previews/facebook-preview.vue"
import GooglePreview from "../components/previews/google-preview.vue"
import SlackPreview from "../components/previews/slack-preview.vue"

// the fieldset's `input` listener would otherwise receive the bubbling native input events of the select
defineOptions({ inheritAttrs: false })

const props = defineProps({
	...field,
	isSite: Boolean,
	options: Array
})

const panel = usePanel()

const meta = ref(null)
const headerLabel = computed(() => {
	const pageTitle = meta.value?.pageTitle

	if (props.isSite && pageTitle) {
		return panel.t("seo.sections.preview.titleWithPage", { title: pageTitle })
	}

	return props.label
})

const previewType = ref(
	window.localStorage.getItem("kSEOPreviewType") ?? props.options[0]?.value ?? "google"
)
watch(previewType, (newType) => {
	window.localStorage.setItem("kSEOPreviewType", newType)
})

const load = async () => {
	const response = await panel.api.get(props.endpoints.field)
	meta.value = response.meta
}

load()
// the preview shows the unsaved changes, a new view state may change the model
usePanelEvent("content.save", load)
usePanelEvent("content.discard", load)
// publishing right after typing cancels the pending save, so `content.save` is not emitted
usePanelEvent("content.publish", load)
watch(() => panel.view.timestamp, load)
</script>

<template>
	<k-field v-if="meta" :help="help" :input="false" :name="name" :type="type" class="k-seo-preview">
		<template #header>
			<div class="k-field-header k-seo-preview__label k-label k-field-label">
				<k-icon type="preview" />
				<span class="k-label-text">
					{{ headerLabel }}
				</span>
				<k-button
					v-if="isSite && meta.panelUrl"
					class="k-seo-preview__panel-button"
					variant="filled"
					size="xs"
					icon="edit"
					@click="panel.view.open(meta.panelUrl)"
				>
					{{ $t("seo.sections.preview.viewPage") }}
				</k-button>
			</div>
		</template>
		<k-select-field
			:value="previewType"
			type="select"
			name="seo-preview-type"
			:aria-label="headerLabel"
			:before="$t('seo.sections.preview.showFor')"
			:options="options"
			:required="true"
			:empty="false"
			@input="previewType = $event"
		/>
		<div class="k-seo-preview__inner">
			<google-preview v-if="previewType === 'google'" v-bind="meta" />
			<facebook-preview v-if="previewType === 'facebook'" v-bind="meta" />
			<slack-preview v-if="previewType === 'slack'" v-bind="meta" />
		</div>
	</k-field>
</template>

<style>
.k-seo-preview__inner {
	margin-top: var(--spacing-2);
}

.k-seo-preview__debugger {
	margin-top: var(--spacing-4);
	display: flex;
	font-size: var(--text-sm);
	color: var(--color-text-dimmed);
	line-height: 1.25rem;
	width: max-content;
	margin-left: auto;

	&:hover {
		text-decoration: underline;
		color: var(--theme-color-text);
	}

	> .k-icon {
		margin-left: var(--spacing-2);
	}
}

.k-seo-preview__label {
	display: flex;
	align-items: center;
	justify-content: flex-start;
	gap: var(--spacing-2);

	> .k-icon {
		color: var(--theme-color-icon);
	}
}

.k-seo-preview__panel-button {
	margin-left: auto;
}
</style>
