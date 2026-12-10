<?php

declare(strict_types=1);

namespace Nicholass003\Axiom\Version\Protocol;

use Nicholass003\Axiom\Codec\CodecBuilder;
use Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\Axiom\Codec\v2259\NetworkSettingsCodec;
use Nicholass003\Axiom\Codec\v2259\TextCodec;
use Nicholass003\Axiom\Packet\NetworkSettingsPacket;
use Nicholass003\Axiom\Packet\TextPacket;
use Nicholass003\Axiom\Version\MinecraftVersionNetwork;
use Nicholass003\Axiom\Version\ProtocolVersion;

/**
 * Bedrock 1.26.70 (protocol 2259).
 *
 * Scaffold: starts from the 2225 codec set while the 2259-specific packets and serializers are
 * ported. Packets whose wire format changed in 2259 must be overridden here; packets added in
 * 2259 (chat, music playback, virtual containers, armour visibility) must be registered.
 */
class Protocol2259 implements ProtocolInterface{

    public static function buildCodecType() : CodecType{
        return Protocol2225::buildCodecType();
    }

    public static function build(?MinecraftVersionNetwork $mc = null) : CodecBuilder{
        return Protocol2225::build($mc)
            ->fork(ProtocolVersion::v2259, $mc?->__toString() ?? "1.26.70")
            ->override(TextPacket::ID, new TextCodec())
            ->override(NetworkSettingsPacket::ID, new NetworkSettingsCodec());
    }
}
