(function ($) {
	"use strict";

	var mapApiLoading = false;
	var mapApiLoaded = false;
	var mapApiFailed = false;
	var geocoderInstance = null;
	var placesLibraryPromise = null;
	var markerLibraryPromise = null;

	var loadMapApi = function () {
		if (mapApiLoading || mapApiLoaded || mapApiFailed) {
			return;
		}

		var apiUrl = acf.get("myhome_google_map_api");
		if (!apiUrl) {
			mapApiFailed = true;
			acf.doAction("myhome_google_map_api_failed");
			return;
		}

		mapApiLoading = true;

		$.ajax({
			url: apiUrl,
			dataType: "script",
			cache: true
		}).done(function () {
			mapApiLoaded = true;
			acf.doAction("myhome_google_map_api_loaded");
		}).fail(function () {
			mapApiFailed = true;
			acf.doAction("myhome_google_map_api_failed");
		});
	};

	var ensureMapApi = function (onReady, onError) {
		if (acf.isset(window, "google", "maps")) {
			mapApiLoaded = true;
			if (onReady) {
				onReady();
			}
			return;
		}

		if (mapApiFailed) {
			if (onError) {
				onError();
			}
			return;
		}

		if (onReady) {
			acf.addAction("myhome_google_map_api_loaded", onReady);
		}
		if (onError) {
			acf.addAction("myhome_google_map_api_failed", onError);
		}

		loadMapApi();
	};

	var ensurePlacesLibrary = function () {
		if (placesLibraryPromise) {
			return placesLibraryPromise;
		}

		var deferred = $.Deferred();

		if (!acf.isset(window, "google", "maps", "importLibrary")) {
			deferred.reject("import_library_missing");
			placesLibraryPromise = deferred.promise();
			return placesLibraryPromise;
		}

		google.maps.importLibrary("places").then(function () {
			deferred.resolve();
		}).catch(function (error) {
			deferred.reject(error);
		});

		placesLibraryPromise = deferred.promise();
		return placesLibraryPromise;
	};

	var ensureMarkerLibrary = function () {
		if (markerLibraryPromise) {
			return markerLibraryPromise;
		}

		var deferred = $.Deferred();

		if (!acf.isset(window, "google", "maps", "importLibrary")) {
			deferred.reject("import_library_missing");
			markerLibraryPromise = deferred.promise();
			return markerLibraryPromise;
		}

		google.maps.importLibrary("marker").then(function () {
			deferred.resolve();
		}).catch(function (error) {
			deferred.reject(error);
		});

		markerLibraryPromise = deferred.promise();
		return markerLibraryPromise;
	};

	var getGeocoder = function () {
		if (geocoderInstance) {
			return geocoderInstance;
		}

		if (!acf.isset(window, "google", "maps", "Geocoder")) {
			return null;
		}

		geocoderInstance = new google.maps.Geocoder();
		return geocoderInstance;
	};

	var Field = acf.Field.extend({
		type: "myhome_google_map_new",
		map: false,
		wait: "load",

		events: {
			"click button[data-name=\"clear\"]": "onClickClear",
			"click button[data-name=\"locate\"]": "onClickLocate",
			"click button[data-name=\"search\"]": "onClickSearch",
			"keydown .search": "onKeydownSearch",
			"keyup .search": "onKeyupSearch",
			"focus .search": "onFocusSearch",
			"blur .search": "onBlurSearch",
			"change .myhome-google-map-disable-autocomplete": "onToggleDisableAutocomplete",
			showField: "onShow"
		},

		$control: function () {
			return this.$(".acf-google-map");
		},

		$search: function () {
			return this.$(".search");
		},

		$canvas: function () {
			return this.$(".canvas");
		},

		$disableAutocomplete: function () {
			return this.$(".myhome-google-map-disable-autocomplete");
		},

		getSearchValueFromElement: function ($input) {
			if (!$input || !$input.length) {
				return "";
			}

			var element = $input[0];
			if (element && typeof element.value !== "undefined") {
				return element.value;
			}

			return $input.val();
		},

		getSearchValue: function () {
			return this.getSearchValueFromElement(this.$search());
		},

		setSearchValue: function (value) {
			var $search = this.$search();
			if (!$search.length) {
				return;
			}

			var element = $search[0];
			if (element && typeof element.value !== "undefined") {
				element.value = value || "";
				return;
			}

			$search.val(value || "");
		},

		setState: function (state) {
			this.$control().removeClass("-value -loading -searching");

			if (state === "default") {
				state = this.val() ? "value" : "";
			}

			if (state) {
				this.$control().addClass("-" + state);
			}
		},

		getValue: function () {
			var value = this.$input().val();
			if (!value) {
				return false;
			}

			try {
				return JSON.parse(value);
			} catch (error) {
				return false;
			}
		},

		setValue: function (value, silent) {
			var next = "";
			if (value) {
				next = JSON.stringify(value);
			}

			acf.val(this.$input(), next);

			if (!silent) {
				this.renderVal(value);
				acf.doAction("google_map_change", value, this.map, this);
			}
		},

		renderVal: function (value) {
			if (value) {
				this.setState("value");
				this.setSearchValue(value.address || "");
				this.setPosition(value.lat, value.lng);
			} else {
				this.setState("");
				this.setSearchValue("");
				if (this.map && this.map.marker) {
					this.setMarkerVisible(this.map.marker, false);
				}
			}
		},

		newLatLng: function (lat, lng) {
			return new google.maps.LatLng(parseFloat(lat), parseFloat(lng));
		},

		isAdvancedMarker: function (marker) {
			return marker && marker.__myhomeAdvanced;
		},

		getMarkerPosition: function (marker) {
			if (!marker) {
				return null;
			}

			var position = this.isAdvancedMarker(marker) ? marker.position : marker.getPosition();
			if (!position) {
				return null;
			}

			if (typeof position.lat === "function") {
				return {
					lat: position.lat(),
					lng: position.lng()
				};
			}

			if (typeof position.lat !== "undefined" && typeof position.lng !== "undefined") {
				return {
					lat: parseFloat(position.lat),
					lng: parseFloat(position.lng)
				};
			}

			return null;
		},

		setMarkerPosition: function (marker, lat, lng) {
			if (!marker) {
				return;
			}

			var position = {
				lat: parseFloat(lat),
				lng: parseFloat(lng)
			};

			if (this.isAdvancedMarker(marker)) {
				marker.position = position;
				return;
			}

			marker.setPosition(position);
		},

		setMarkerVisible: function (marker, visible) {
			if (!marker) {
				return;
			}

			if (this.isAdvancedMarker(marker)) {
				marker.map = visible ? this.map : null;
				return;
			}

			marker.setVisible(visible);
		},

		setPosition: function (lat, lng) {
			this.setMarkerPosition(this.map.marker, lat, lng);
			this.setMarkerVisible(this.map.marker, true);
			this.center();
		},

		center: function () {
			var position = this.getMarkerPosition(this.map.marker);
			var lat = position ? position.lat : this.get("lat");
			var lng = position ? position.lng : this.get("lng");

			this.map.setCenter({
				lat: parseFloat(lat),
				lng: parseFloat(lng)
			});
		},

		initialize: function () {
			this.disableAutocomplete = this.$disableAutocomplete().is(":checked");

			if (acf.get("myhome_google_map_api_missing") && !acf.isset(window, "google", "maps")) {
				this.showNotice({
					text: acf.__("Google Maps JavaScript API key is missing."),
					type: "error"
				});
				return;
			}

			ensureMapApi(this.initializeMap.bind(this), this.onMapApiError.bind(this));
		},

		onMapApiError: function () {
			this.showNotice({
				text: acf.__("Google Maps JavaScript API failed to load."),
				type: "error"
			});
		},

		initializeMap: function () {
			if (!acf.isset(window, "google", "maps")) {
				this.onMapApiError();
				return;
			}

			if (!getGeocoder()) {
				this.showNotice({
					text: acf.__("Google Maps Geocoder is not available."),
					type: "error"
				});
			}

			var value = this.getValue();
			var mapDefaults = acf.parseArgs(value, {
				zoom: this.get("zoom"),
				lat: this.get("lat"),
				lng: this.get("lng")
			});

			var args = {
				scrollwheel: false,
				zoom: parseInt(mapDefaults.zoom, 10),
				center: {
					lat: parseFloat(mapDefaults.lat),
					lng: parseFloat(mapDefaults.lng)
				},
				mapTypeId: google.maps.MapTypeId.ROADMAP,
				marker: {
					draggable: true,
					raiseOnDrag: true
				},
				autocomplete: {}
			};

			if (acf.get("myhome_google_map_map_id")) {
				args.mapId = acf.get("myhome_google_map_map_id");
			}

			args = acf.applyFilters("google_map_args", args, this);
			this.autocompleteArgs = args.autocomplete || {};

			var map = new google.maps.Map(this.$canvas()[0], args);
			var markerArgs = acf.parseArgs(args.marker, {
				draggable: true,
				raiseOnDrag: true,
				map: map
			});
			markerArgs = acf.applyFilters("google_map_marker_args", markerArgs, this);

			this.createMarker(map, markerArgs).done(function (marker) {
				this.addMapEvents(map, marker);

				map.acf = this;
				map.marker = marker;
				map.autocomplete = false;
				this.map = map;

				this.initAutocomplete();

				if (value) {
					this.setPosition(value.lat, value.lng);
				}

				acf.doAction("google_map_init", map, marker, this);
			}.bind(this));
		},

		createMarker: function (map, markerArgs) {
			var deferred = $.Deferred();

			ensureMarkerLibrary().done(function () {
				var mapId = map && typeof map.get === "function" ? map.get("mapId") : null;
				if (acf.isset(google, "maps", "marker", "AdvancedMarkerElement") && mapId) {
					var advancedArgs = {
						map: markerArgs.map || map,
						gmpDraggable: markerArgs.draggable !== false
					};

					if (markerArgs.position) {
						advancedArgs.position = markerArgs.position;
					}
					if (markerArgs.title) {
						advancedArgs.title = markerArgs.title;
					}

					var marker = new google.maps.marker.AdvancedMarkerElement(advancedArgs);
					marker.__myhomeAdvanced = true;
					deferred.resolve(marker);
					return;
				}

				deferred.resolve(new google.maps.Marker(markerArgs));
			}).fail(function () {
				deferred.resolve(new google.maps.Marker(markerArgs));
			});

			return deferred.promise();
		},

		initAutocomplete: function () {
			var self = this;

			ensurePlacesLibrary().done(function () {
				if (acf.isset(google, "maps", "places", "PlaceAutocompleteElement")) {
					self.initPlaceAutocompleteElement();
					return;
				}

				if (!acf.isset(google, "maps", "places", "Autocomplete")) {
					self.showNotice({
						text: acf.__("Google Maps Places API is not available."),
						type: "error"
					});
					return;
				}

				var args = acf.parseArgs(self.autocompleteArgs || {}, {});
				if (!args.fields) {
					args.fields = [
						"address_components",
						"geometry",
						"formatted_address",
						"place_id",
						"name"
					];
				}

				args = acf.applyFilters("google_map_autocomplete_args", args, self);

				var autocomplete = new google.maps.places.Autocomplete(self.$search()[0], args);
				autocomplete.bindTo("bounds", self.map);

				self.map.autocomplete = autocomplete;
				self.autocomplete = autocomplete;

				google.maps.event.addListener(autocomplete, "place_changed", function () {
					self.searchPlace(autocomplete.getPlace());
				});
			}).fail(function () {
				self.showNotice({
					text: acf.__("Google Maps Places API is not available."),
					type: "error"
				});
			});
		},

		buildPlaceAutocompleteOptions: function (args) {
			var options = {};

			if (args.includedPrimaryTypes) {
				options.includedPrimaryTypes = args.includedPrimaryTypes;
			} else if (args.types) {
				options.includedPrimaryTypes = Array.isArray(args.types) ? args.types : [args.types];
			}

			if (args.includedRegionCodes) {
				options.includedRegionCodes = args.includedRegionCodes;
			} else if (args.componentRestrictions && args.componentRestrictions.country) {
				options.includedRegionCodes = Array.isArray(args.componentRestrictions.country)
					? args.componentRestrictions.country
					: [args.componentRestrictions.country];
			}

			if (args.locationBias) {
				options.locationBias = args.locationBias;
			}
			if (args.locationRestriction) {
				options.locationRestriction = args.locationRestriction;
			}
			if (args.origin) {
				options.origin = args.origin;
			}
			if (args.requestedLanguage) {
				options.requestedLanguage = args.requestedLanguage;
			}
			if (args.requestedRegion) {
				options.requestedRegion = args.requestedRegion;
			}
			if (args.unitSystem) {
				options.unitSystem = args.unitSystem;
			}

			return options;
		},

		initPlaceAutocompleteElement: function () {
			var args = acf.parseArgs(this.autocompleteArgs || {}, {});
			args = acf.applyFilters("google_map_autocomplete_args", args, this);

			var options = this.buildPlaceAutocompleteOptions(args);
			var placeElement = new google.maps.places.PlaceAutocompleteElement(options);
			placeElement.className = "search";

			var $search = this.$search();
			if ($search.length) {
				$search.after(placeElement);
				$search.remove();
			}

			this.autocompleteElement = placeElement;
			this.map.autocomplete = placeElement;
			this.autocomplete = placeElement;

			var value = this.val();
			if (value && value.address) {
				placeElement.value = value.address;
			}

			var $placeElement = $(placeElement);
			placeElement.addEventListener("keydown", function (event) {
				this.onKeydownSearch(event, $placeElement);
			}.bind(this));

			placeElement.addEventListener("keyup", function (event) {
				this.onKeyupSearch(event, $placeElement);
			}.bind(this));

			placeElement.addEventListener("focus", function (event) {
				this.onFocusSearch(event, $placeElement);
			}.bind(this));

			placeElement.addEventListener("blur", function (event) {
				this.onBlurSearch(event, $placeElement);
			}.bind(this));

			placeElement.addEventListener("gmp-select", function (event) {
				this.handlePlacePredictionSelection(event);
			}.bind(this));

			placeElement.addEventListener("gmp-error", function () {
				this.showNotice({
					text: acf.__("Google Maps Places API is not available."),
					type: "error"
				});
			}.bind(this));
		},

		handlePlacePredictionSelection: function (event) {
			if (!event || !event.placePrediction) {
				return;
			}

			var place = event.placePrediction.toPlace();
			place.fetchFields({
				fields: [
					"formattedAddress",
					"location",
					"addressComponents",
					"displayName",
					"id"
				]
			}).then(function (response) {
				this.searchPlace(response && response.place ? response.place : place);
			}.bind(this)).catch(function () {
				this.showNotice({
					text: acf.__("Google Maps Places API is not available."),
					type: "error"
				});
			}.bind(this));
		},

		addMapEvents: function (map, marker) {
			var self = this;

			google.maps.event.addListener(map, "click", function (event) {
				self.searchPosition(event.latLng.lat(), event.latLng.lng());
			});

			google.maps.event.addListener(marker, "dragend", function () {
				var position = self.getMarkerPosition(marker);
				if (!position) {
					return;
				}
				self.searchPosition(position.lat, position.lng);
			});

			google.maps.event.addListener(map, "zoom_changed", function () {
				var value = self.val();
				if (value) {
					value.zoom = map.getZoom();
					self.setValue(value, true);
				}
			});
		},

		searchPosition: function (lat, lng) {
			this.setState("loading");

			var currentValue = this.val() || {};
			if (this.disableAutocomplete) {
				var nextValue = acf.parseArgs(currentValue, {});
				nextValue.lat = lat;
				nextValue.lng = lng;
				nextValue.zoom = this.map.getZoom();
				nextValue.address = currentValue.address || "";
				this.setState("");
				this.val(nextValue);
				return;
			}

			var geocoder = getGeocoder();
			if (!geocoder) {
				this.setState("");
				this.showNotice({
					text: acf.__("Google Maps Geocoder is not available."),
					type: "error"
				});
				return;
			}

			geocoder.geocode({location: {lat: lat, lng: lng}}, function (results, status) {
				this.setState("");

				if (status !== "OK" || !results[0]) {
					this.showNotice({
						text: acf.__("Location not found: %s").replace("%s", status),
						type: "warning"
					});
					return;
				}

				var parsed = this.parseResult(results[0]);
				parsed.lat = lat;
				parsed.lng = lng;
				this.val(parsed);
			}.bind(this));
		},

		searchPlace: function (place) {
			if (!place) {
				return;
			}

			if (place.geometry || place.location) {
				if (!place.formatted_address && place.formattedAddress) {
					place.formatted_address = place.formattedAddress;
				}
				if (!place.formatted_address) {
					place.formatted_address = this.getSearchValue();
				}
				this.val(this.parseResult(place));
			} else if (place.name || place.displayName) {
				this.searchAddress(place.name || place.displayName);
			}
		},

		searchAddress: function (address) {
			if (!address) {
				return;
			}

			var parts = address.split(",");
			if (parts.length === 2) {
				var lat = parseFloat(parts[0]);
				var lng = parseFloat(parts[1]);
				if (lat && lng) {
					this.searchPosition(lat, lng);
					return;
				}
			}

			this.setState("loading");

			var geocoder = getGeocoder();
			if (!geocoder) {
				this.setState("");
				this.showNotice({
					text: acf.__("Google Maps Geocoder is not available."),
					type: "error"
				});
				return;
			}

			geocoder.geocode({address: address}, function (results, status) {
				this.setState("");

				if (status !== "OK" || !results[0]) {
					this.showNotice({
						text: acf.__("Location not found: %s").replace("%s", status),
						type: "warning"
					});
					return;
				}

				var parsed = this.parseResult(results[0]);
				parsed.address = address;
				this.val(parsed);
			}.bind(this));
		},

		searchLocation: function () {
			if (!navigator.geolocation) {
				alert(acf.__("Sorry, this browser does not support geolocation"));
				return;
			}

			this.setState("loading");

			navigator.geolocation.getCurrentPosition(function (position) {
				this.setState("");
				this.searchPosition(position.coords.latitude, position.coords.longitude);
			}.bind(this), function () {
				this.setState("");
			}.bind(this));
		},

		getResultLocation: function (result) {
			if (result.geometry && result.geometry.location) {
				return {
					lat: result.geometry.location.lat(),
					lng: result.geometry.location.lng()
				};
			}

			if (result.location) {
				if (typeof result.location.lat === "function") {
					return {
						lat: result.location.lat(),
						lng: result.location.lng()
					};
				}

				if (typeof result.location.lat !== "undefined" && typeof result.location.lng !== "undefined") {
					return {
						lat: parseFloat(result.location.lat),
						lng: parseFloat(result.location.lng)
					};
				}
			}

			return {
				lat: 0,
				lng: 0
			};
		},

		getResultAddressComponents: function (result) {
			var components = result.address_components || result.addressComponents || [];

			return components.map(function (component) {
				if (component.long_name || component.short_name) {
					return component;
				}

				return {
					long_name: component.longText || "",
					short_name: component.shortText || component.longText || "",
					types: component.types || []
				};
			});
		},

		parseResult: function (result) {
			var location = this.getResultLocation(result);
			var parsed = {
				address: result.formatted_address || result.formattedAddress || "",
				lat: location.lat,
				lng: location.lng,
				zoom: this.map.getZoom()
			};

			if (result.place_id || result.id) {
				parsed.place_id = result.place_id || result.id;
			}

			if (result.name || result.displayName) {
				parsed.name = result.name || result.displayName;
			}

			var componentMap = {
				street_number: ["street_number"],
				street_name: ["street_address", "route"],
				city: ["locality", "postal_town"],
				state: [
					"administrative_area_level_1",
					"administrative_area_level_2",
					"administrative_area_level_3",
					"administrative_area_level_4",
					"administrative_area_level_5"
				],
				post_code: ["postal_code"],
				country: ["country"]
			};

			var addressComponents = this.getResultAddressComponents(result);
			for (var key in componentMap) {
				for (var i = 0; i < addressComponents.length; i++) {
					var component = addressComponents[i];
					if (!component.types || !component.types.length) {
						continue;
					}
					var componentType = component.types[0];
					if (componentMap[key].indexOf(componentType) !== -1) {
						parsed[key] = component.long_name || component.longText || "";
						var shortValue = component.short_name || component.shortText || component.long_name || component.longText;
						if (parsed[key] !== shortValue) {
							parsed[key + "_short"] = shortValue;
						}
					}
				}
			}

			return acf.applyFilters("google_map_result", parsed, result, this.map, this);
		},

		onClickClear: function () {
			this.val(false);
		},

		onClickLocate: function () {
			this.searchLocation();
		},

		onClickSearch: function () {
			this.searchAddress(this.getSearchValue());
		},

		onFocusSearch: function (event, $input) {
			var value = this.val();
			var address = value ? value.address : "";

			if (this.getSearchValueFromElement($input) !== address) {
				this.setState("searching");
			}
		},

		onBlurSearch: function (event, $input) {
			var value = this.val();
			var address = value ? value.address : "";

			if (this.getSearchValueFromElement($input) === address) {
				this.setState("default");
			}
		},

		onKeyupSearch: function (event, $input) {
			var value = this.val();
			var address = value ? value.address : "";
			var currentValue = this.getSearchValueFromElement($input);

			if (currentValue) {
				if (currentValue !== address) {
					this.setState("searching");
				} else {
					this.setState("default");
				}
			} else {
				this.val(false);
				this.setState("default");
			}
		},

		onKeydownSearch: function (event, $input) {
			if (event.which === 13) {
				event.preventDefault();
				if ($input && $input.length) {
					$input.blur();
				}
			}
		},

		onToggleDisableAutocomplete: function (event, $input) {
			this.disableAutocomplete = $input.is(":checked");
		},

		onShow: function () {
			if (this.map) {
				this.setTimeout(this.center);
			}
		}
	});

	acf.registerFieldType(Field);
})(jQuery);
