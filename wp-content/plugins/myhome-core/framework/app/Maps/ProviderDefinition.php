<?php

namespace Tangibledesign\Framework\Maps;

class ProviderDefinition
{
    private string $mode;
    private string $label;
    private MapProviderInterface $mapProvider;
    private PlaceProviderInterface $placeProvider;
    private ClusterProviderInterface $clusterProvider;
    private CapabilityMatrix $capabilities;
    private bool $legacyOnly;
    private bool $publicSelectable;
    private array $assetManifests;

    public function __construct(
        string $mode,
        string $label,
        MapProviderInterface $mapProvider,
        PlaceProviderInterface $placeProvider,
        ClusterProviderInterface $clusterProvider,
        CapabilityMatrix $capabilities,
        array $assetManifests = [],
        bool $legacyOnly = false,
        bool $publicSelectable = true
    ) {
        $this->mode = $mode;
        $this->label = $label;
        $this->mapProvider = $mapProvider;
        $this->placeProvider = $placeProvider;
        $this->clusterProvider = $clusterProvider;
        $this->capabilities = $capabilities;
        $this->assetManifests = $assetManifests;
        $this->legacyOnly = $legacyOnly;
        $this->publicSelectable = $publicSelectable;
    }

    public function getMode(): string
    {
        return $this->mode;
    }

    public function getLabel(): string
    {
        return $this->label;
    }

    public function getMapProvider(): MapProviderInterface
    {
        return $this->mapProvider;
    }

    public function getPlaceProvider(): PlaceProviderInterface
    {
        return $this->placeProvider;
    }

    public function getClusterProvider(): ClusterProviderInterface
    {
        return $this->clusterProvider;
    }

    public function getCapabilities(): CapabilityMatrix
    {
        return $this->capabilities;
    }

    public function isLegacyOnly(): bool
    {
        return $this->legacyOnly;
    }

    public function isPublicSelectable(): bool
    {
        return $this->publicSelectable;
    }

    public function getAssetManifest(string $surface): AssetManifest
    {
        $manifest = $this->assetManifests[$surface] ?? null;
        if ($manifest instanceof AssetManifest) {
            return $manifest;
        }

        return new AssetManifest($surface);
    }

    public function toArray(): array
    {
        $assets = [];
        foreach ($this->assetManifests as $surface => $manifest) {
            if ($manifest instanceof AssetManifest) {
                $assets[$surface] = $manifest->toArray();
            }
        }

        return [
            'mode' => $this->getMode(),
            'label' => $this->getLabel(),
            'legacyOnly' => $this->isLegacyOnly(),
            'publicSelectable' => $this->isPublicSelectable(),
            'mapProvider' => $this->getMapProvider()->toArray(),
            'placeProvider' => $this->getPlaceProvider()->toArray(),
            'clusterProvider' => $this->getClusterProvider()->toArray(),
            'capabilities' => $this->getCapabilities()->toArray(),
            'assets' => $assets,
        ];
    }
}
