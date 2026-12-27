<?php

namespace Tangibledesign\Framework\Maps;

class AssetResolver
{
    public function resolve(ProviderDefinition $definition, string $surface): AssetManifest
    {
        return $definition->getAssetManifest($surface);
    }

    public function forRuntime(MapsV2Runtime $runtime, string $surface): AssetManifest
    {
        return $this->resolve($runtime->getDefinition(), $surface);
    }
}
