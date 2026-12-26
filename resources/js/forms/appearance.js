// Shows a new theme at once and saves it in the background.
export function appearanceForm() {
    return {
        async save() {
            const data = new FormData(this.$root);
            document.documentElement.dataset.theme = data.get('theme');

            try {
                const response = await fetch(this.$root.action, { method: 'POST', body: data });

                if (!response.ok) throw new Error();
            } catch {
                this.$root.submit();
                return;
            }

            // The menu has another shape now, and only the server draws it.
            if (data.get('menu') !== this.$root.dataset.menu || data.has('hide_menu') !== 'hides' in this.$root.dataset) {
                window.location.reload();
            }
        },
    };
}
