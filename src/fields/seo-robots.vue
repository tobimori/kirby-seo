<template>
	<k-field
		v-bind="$props"
		:class="['k-seo-robots-field', $attrs.class]"
		:input="id"
		:style="$attrs.style"
	>
		<div class="k-seo-robots-field-control">
			<k-button
				v-if="value !== 'default'"
				:disabled="disabled"
				:title="$t('seo.fields.robots.reset')"
				class="k-seo-robots-field-reset"
				icon="undo"
				size="xs"
				@click="reset"
			/>
			<span v-else :id="`${id}-default`" class="k-seo-robots-field-default">
				{{ $t("seo.fields.robots.default") }}
			</span>
			<div class="k-choice-input">
				<input
					:id="id"
					:aria-describedby="describedBy"
					:checked="effective"
					:disabled="disabled"
					data-variant="toggle"
					role="switch"
					type="checkbox"
					@change="toggle"
				/>
				<!-- a second label element would give the switch two accessible names -->
				<span class="k-choice-input-label" aria-hidden="true" @click="toggle">
					{{ $t(effective ? "seo.common.yes" : "seo.common.no") }}
				</span>
			</div>
		</div>
		<template v-if="help" #help>
			<k-text :id="`${id}-help`" :text="help" class="k-help k-field-help" />
		</template>
	</k-field>
</template>

<script>
export default {
	extends: "k-toggles-field",
	props: {
		inherited: {
			type: Boolean,
			default: null
		}
	},
	emits: ["input"],
	computed: {
		effective() {
			return this.value === "default" ? (this.inherited ?? true) : this.value === "true"
		},
		describedBy() {
			const ids = []

			if (this.value === "default") {
				ids.push(`${this.id}-default`)
			}

			if (this.help) {
				ids.push(`${this.id}-help`)
			}

			return ids.join(" ") || null
		}
	},
	methods: {
		focus() {
			this.$el.querySelector("input")?.focus()
		},
		toggle() {
			if (!this.disabled) {
				this.$emit("input", String(!this.effective))
			}
		},
		reset() {
			this.$emit("input", "default")
			// the reset button disappears with the default value
			this.$nextTick(() => this.focus())
		}
	}
}
</script>

<style>
.k-seo-robots-field {
	display: grid;
	grid-template-columns: minmax(0, 1fr) auto;
	grid-template-areas: "header input" "footer footer";
	align-items: center;
	column-gap: var(--spacing-3);
	padding: var(--spacing-1) var(--spacing-1) var(--spacing-2) var(--spacing-3);
	background: var(--item-color-back);
	box-shadow: var(--item-shadow);
	border-radius: var(--rounded);
}
.k-seo-robots-field > .k-field-header {
	grid-area: header;
	margin: 0;
}
.k-seo-robots-field > .k-field-footer {
	grid-area: footer;
	margin: 0;
	font-size: var(--text-xs);
}
/* in narrow columns some descriptions wrap, all rows keep the same height */
@container column (width < 32rem) {
	.k-seo-robots-field .k-field-help {
		min-height: 2lh;
	}
}

.k-seo-robots-field-control {
	grid-area: input;
	display: flex;
	align-items: center;
	gap: var(--spacing-2);
	height: var(--height-sm);
	padding-inline-end: var(--spacing-1);
}
.k-seo-robots-field-default {
	color: var(--color-text-dimmed);
}
.k-seo-robots-field-reset.k-button {
	--button-color-icon: var(--color-text-dimmed);
	--icon-size: 12px;
}
.k-seo-robots-field-reset.k-button:hover {
	--button-color-icon: var(--color-text);
}
.k-seo-robots-field-control .k-choice-input {
	align-items: center;
}
.k-seo-robots-field-control .k-choice-input input {
	top: 0;
}
.k-seo-robots-field-control .k-choice-input-label {
	min-width: 2rem;
	cursor: pointer;
}

/* the fieldset puts a large gap between fields, robots fields next to each other form a list like k-items */
.k-column:has(> .k-seo-robots-field) + .k-column:has(> .k-seo-robots-field) {
	margin-top: calc(2px - var(--spacing-8));
}
</style>
