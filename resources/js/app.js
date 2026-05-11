import Alpine from 'alpinejs'
import focus from '@alpinejs/focus'
import persist from '@alpinejs/persist'

Alpine.plugin(focus)
Alpine.plugin(persist)

// ── Global helpers ────────────────────────────────────────────
Alpine.store('flash', {
    message: '',
    type: 'success',
    show(msg, type = 'success') {
        this.message = msg
        this.type = type
        setTimeout(() => this.message = '', 4000)
    }
})

// ── Sidebar state (persisted) ─────────────────────────────────
Alpine.store('sidebar', {
    open: Alpine.$persist(true).as('sidebar_open')
})

// ── Confirm dialog ────────────────────────────────────────────
Alpine.data('confirmDelete', (url, message = 'Are you sure you want to delete this?') => ({
    open: false,
    url,
    message,
    confirm() {
        const form = document.createElement('form')
        form.method = 'POST'
        form.action = this.url
        const method = document.createElement('input')
        method.name = '_method'; method.value = 'DELETE'; method.type = 'hidden'
        const token = document.createElement('input')
        token.name = '_token'; token.value = document.querySelector('meta[name=csrf-token]').content; token.type = 'hidden'
        form.appendChild(method); form.appendChild(token)
        document.body.appendChild(form)
        form.submit()
    }
}))

// ── Status badge color map ────────────────────────────────────
window.vehicleStatusClass = (status) => {
    const map = {
        pending: 'badge-gray', in_yard: 'badge-blue', inspected: 'badge-indigo',
        selected: 'badge-purple', loading: 'badge-amber', loaded: 'badge-orange',
        in_transit: 'badge-sky', at_destination: 'badge-teal',
        delivered: 'badge-green', cancelled: 'badge-red',
    }
    return map[status] ?? 'badge-gray'
}

window.containerStatusClass = (status) => {
    const map = {
        open: 'badge-green', loading: 'badge-amber', sealed: 'badge-orange',
        in_transit: 'badge-sky', arrived: 'badge-teal', cleared: 'badge-indigo', delivered: 'badge-gray',
    }
    return map[status] ?? 'badge-gray'
}

window.Alpine = Alpine
Alpine.start()
