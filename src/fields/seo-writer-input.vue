<script>
export default {
	extends: "k-writer-input",
	methods: {
		createNodes() {
			return this.$options.extends.methods.createNodes
				.call(this)
				.filter((ext) => ext.name !== "hardBreak")
		}
	}
}
</script>

<style>
.k-field-type-seo-writer {
	img.ProseMirror-separator {
		display: inline-block;
		width: 0;
		height: 0;
		margin: 0;
		padding: 0;
		border: 0;
		overflow: hidden;
	}

	/* Kirby's `.k-text > img + *` rule would push the next node one line down */
	img.ProseMirror-separator + * {
		margin-block-start: 0;
	}

	br.ProseMirror-trailingBreak {
		display: none;
	}

	.k-writer-input .k-toolbar-button {
		padding-inline: 1.25rem;
		--button-width: auto;
		flex-basis: max-content;

		&::after {
			content: attr(title);
		}

		&:not(:first-child) {
			border-left: 1px solid var(--toolbar-border);
		}
	}
}
</style>
