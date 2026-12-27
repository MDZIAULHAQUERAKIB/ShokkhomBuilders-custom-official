"use strict"

function tdfSetFieldTitle(fieldKey) {
    const field = window.tdfElementor.fields.find((field) => {
        return field.key === fieldKey
    })

    if (typeof field === 'undefined') {
        return fieldKey
    }

    return field.name
}

function tdfIsAbsoluteUrl(url) {
    return typeof url === 'string' && /^https?:\/\//i.test(url.trim())
}

function tdfResolveElementSettingsModel(controlView) {
    if (
        controlView.container
        && controlView.container.settings
        && typeof controlView.container.settings.get === 'function'
    ) {
        return controlView.container.settings
    }

    if (
        controlView.elementSettingsModel
        && typeof controlView.elementSettingsModel.get === 'function'
    ) {
        return controlView.elementSettingsModel
    }

    return null
}

function tdfBindIdxPluginEditorButtonEvent() {
    if (window.tdfIdxPluginEditorButtonEventBound) {
        return
    }

    if (
        typeof window.elementor === 'undefined'
        || !window.elementor.channels
        || !window.elementor.channels.editor
    ) {
        return
    }

    window.tdfIdxPluginEditorButtonEventBound = true

    window.elementor.channels.editor.on('myhome:idxplugin:open-widget-editor', (controlView) => {
        if (!controlView || !controlView.model || typeof controlView.model.get !== 'function') {
            return
        }

        const selectControlKey = controlView.model.get('select_control_key')
        if (typeof selectControlKey !== 'string' || selectControlKey === '') {
            return
        }

        const elementSettingsModel = tdfResolveElementSettingsModel(controlView)
        if (!elementSettingsModel) {
            return
        }

        let widgetEditUrls = controlView.model.get('widget_edit_urls')
        if (typeof widgetEditUrls !== 'object' || widgetEditUrls === null) {
            widgetEditUrls = {}
        }

        let autoEditUrl = controlView.model.get('auto_edit_url')
        if (typeof autoEditUrl !== 'string') {
            autoEditUrl = ''
        }

        let selectedWidgetId = elementSettingsModel.get(selectControlKey)
        if (selectedWidgetId === undefined || selectedWidgetId === null) {
            selectedWidgetId = ''
        }

        selectedWidgetId = String(selectedWidgetId).trim()

        let targetUrl = ''
        if (
            selectedWidgetId !== ''
            && selectedWidgetId !== 'auto'
            && Object.prototype.hasOwnProperty.call(widgetEditUrls, selectedWidgetId)
        ) {
            targetUrl = widgetEditUrls[selectedWidgetId]
        }

        if (targetUrl === '') {
            targetUrl = autoEditUrl
        }

        if (!tdfIsAbsoluteUrl(targetUrl)) {
            return
        }

        window.open(targetUrl, '_blank', 'noopener')
    })
}

jQuery(document).ready(() => {
    tdfBindIdxPluginEditorButtonEvent()

    jQuery(window).on('elementor:init', () => {
        tdfBindIdxPluginEditorButtonEvent()
    })
})
