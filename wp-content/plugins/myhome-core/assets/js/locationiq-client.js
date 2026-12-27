(function (window) {
    const LOCATIONIQ_API_BASE_URL = 'https://api.locationiq.com/v1'
    const LOCATIONIQ_REVERSE_BASE_URL = 'https://us1.locationiq.com/v1'
    const AUTOCOMPLETE_URL = LOCATIONIQ_API_BASE_URL + '/autocomplete'
    const REVERSE_URL = LOCATIONIQ_REVERSE_BASE_URL + '/reverse'
    const MAP_TYPES = Object.freeze({
        roadmap: 'roadmap',
    })
    const STYLE_URLS = Object.freeze({
        [MAP_TYPES.roadmap]: 'https://tiles.locationiq.com/v3/streets/vector.json',
    })

    function normalizeMapType(mapType) {
        return MAP_TYPES.roadmap
    }

    function request(url, params) {
        return jQuery.ajax({
            url: url,
            type: 'GET',
            dataType: 'json',
            data: params,
        })
    }

    function ensureKey(key) {
        if (!key) {
            return jQuery.Deferred().reject(new Error('LocationIQ API key is missing. Add it in MyHome Panel > Settings > Maps, or switch to an alternative map provider.')).promise()
        }

        return false
    }

    function getLanguage(config) {
        if (config && config.language) {
            return config.language
        }

        if (window.myhomeLocationIqLanguage) {
            return window.myhomeLocationIqLanguage
        }

        return ''
    }

    window.MyHomeLocationIqClient = {
        autocomplete(config) {
            const keyError = ensureKey(config.key)
            if (keyError) {
                return keyError
            }

            const params = {
                key: config.key,
                q: config.query,
                format: 'json',
                normalizecity: 1,
                addressdetails: 1,
                statecode: 1,
                limit: config.limit || 5,
            }
            const language = getLanguage(config)
            if (language) {
                params['accept-language'] = language
            }

            if (Array.isArray(config.countries) && config.countries.length > 0) {
                params.countrycodes = config.countries.join(',')
            }

            return request(AUTOCOMPLETE_URL, params)
        },
        reverse(config) {
            const keyError = ensureKey(config.key)
            if (keyError) {
                return keyError
            }

            const params = {
                key: config.key,
                lat: config.lat,
                lon: config.lng,
                format: 'json',
            }
            const language = getLanguage(config)
            if (language) {
                params['accept-language'] = language
            }

            return request(REVERSE_URL, params)
        },
        normalizeMapType(mapType) {
            return normalizeMapType(mapType)
        },
        getSupportedMapTypes() {
            return Object.keys(STYLE_URLS)
        },
        getStyleUrl(key, mapType = MAP_TYPES.roadmap) {
            if (!key) {
                return ''
            }

            const normalizedMapType = normalizeMapType(mapType)
            const styleUrl = STYLE_URLS[normalizedMapType]
            if (!styleUrl) {
                return ''
            }

            return styleUrl + '?key=' + encodeURIComponent(key)
        },
    }
})(window)
