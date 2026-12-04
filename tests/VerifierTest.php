<?php

/**
 * @package ThemePlate
 */

namespace Tests;

use CardanoPHP\Verifier;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class VerifierTest extends TestCase
{
    /** @return array<int, array<int, string>> */
    public static function forTestVerify(): array
    {
        // phpcs:disable Generic.Files.LineLength.TooLong
        return [
            [
                '84582aa201276761646472657373581de118987c1612069d4080a0eb247820cb987fea81bddeaafdd41f996281a166686173686564f458264175677573746120416461204b696e672c20436f756e74657373206f66204c6f76656c61636558401712458b19f606b322982f6290c78529a235b56c0f1cec4f24b12a8660b40cd37f4c5440a465754089c462ed4b0d613bffaee3d1833516569fda4852f42a4a0f',
                'a4010103272006215820b89526fd6bf4ba737c55ea90670d16a27f8de6cc1982349b3b676705a2f420c6',
                'Augusta Ada King, Countess of Lovelace',
                'stake1uyvfslqkzgrf6syq5r4jg7pqewv8l65phh024lw5r7vk9qgznhyty',
            ],
            [
                '845846a201276761646472657373583900839f2b84c766291d7ae24649529a73b05f32acf4b76f71e0ac6ffaa5ce77e7c1ae5caa5c8b525d8d457e5635b84969d48785b1072a10b910a166686173686564f456412074657374206d6573736167652066726f6d204a535840c236a5008fe4c5207b2567ed57b6d784716f61f7b0f8a6d72a01306497bbdf0142d0be941db2f31d18ac34021323f239f481373bd54e1b49c12d8f231c165008',
                'a401010327200621582062ed9a163e31c41523248928b311800a50cf93b26fc4bf31993e0acc508f6cb0',
                'A test message from JS',
                'addr_test1qzpe72uycanzj8t6ufryj556wwc97v4v7jmk7u0q43hl4fwwwlnurtju4fwgk5ja34zhu434hpykn4y8skcsw2sshygqwfe2qk',
            ],
            [
                '84582aa201276761646472657373581d617863b5c43bdf0a06608abc82f0573a549714ff69166074dcdde393d8a166686173686564f44b48656c6c6f20776f726c645840fc58155f0cee05bc00e7299af1df1f159ac82a46a055786b259657934eff346eec81349d4678ceabc79f213c66a2bdbfd4ea5d9ebdc630bee5ac9cce75cfc001',
                'a4010103272006215820755b017578b701dc9ddd4eaee67015b4ca8baf66293b7b1d204df426c0ceccb9',
                'Hello world',
                'addr1v9ux8dwy800s5pnq327g9uzh8f2fw98ldytxqaxumh3e8kqumfr6d',
            ],
            [
                '845882a30127045839017e80b5521b1645d8661bb04f4bcb3dcb6aec0846e951d465daa036b8aa5b76c1216be7a5a17aacff34c624c9b291c7a4a97182f01666591367616464726573735839017e80b5521b1645d8661bb04f4bcb3dcb6aec0846e951d465daa036b8aa5b76c1216be7a5a17aacff34c624c9b291c7a4a97182f016665913a166686173686564f45174657374696e672064617461207369676e584080c811321a74ded27bbe97da749d2fd890d9200a917892d4065d94ddf431e2f32bad4b5d39091df3bd2a9bfc5675a5759f9f33c4ba1fdf11950d579b9cd5410c',
                'a50101025839017e80b5521b1645d8661bb04f4bcb3dcb6aec0846e951d465daa036b8aa5b76c1216be7a5a17aacff34c624c9b291c7a4a97182f016665913032720062158201969ae339850bbdf2bac44939fd288174acd0f9de15a4028e334db77414f4da3',
                'testing data sign',
                'addr1q9lgpd2jrvtytkrxrwcy7j7t8h9k4mqggm54r4r9m2srdw92tdmvzgttu7j6z74vlu6vvfxfk2gu0f9fwxp0q9nxtyfsdvmqec',
            ],
            [
                '845882a30127045839008630098a25bf49e54c50b26f2835427dcbecb9fd88e8f3d6fb6a3f9f6564074356727cd34f9c12d0b113e7a362bd444e442b2a2b58b0fca767616464726573735839008630098a25bf49e54c50b26f2835427dcbecb9fd88e8f3d6fb6a3f9f6564074356727cd34f9c12d0b113e7a362bd444e442b2a2b58b0fca7a166686173686564f458384c6f72656d20697073756d20646f6c6f722073697420616d657420636f6e7365637465747572206164697069736963696e6720656c69742e5840bf14e0787aad8dc267335abde064e2d7eeb228aeeb0041b8b3e29e41bbc06c08819d0c747b4db62bedede9c8c9bf3fb28c1dc5d1f7f31978e394d2799f8b2809',
                'a50101025839008630098a25bf49e54c50b26f2835427dcbecb9fd88e8f3d6fb6a3f9f6564074356727cd34f9c12d0b113e7a362bd444e442b2a2b58b0fca7032720062158209bb685d1be41a2c0bec4aef31319c303ddcd69fcb93e7b5a0503cbcf6b46d931',
                'Lorem ipsum dolor sit amet consectetur adipisicing elit.',
                'addr_test1qzrrqzv2ykl5ne2v2zex72p4gf7uhm9elkyw3u7kld4rl8m9vsr5x4nj0nf5l8qj6zc38earv275gnjy9v4zkk9sljnsr3ec7g',
            ],
            [
                '84584aa3012704581de0858cf822c956f933ec4a24a4d5a5dc4b475c04d59e02e11686028e6c6761646472657373581de0858cf822c956f933ec4a24a4d5a5dc4b475c04d59e02e11686028e6ca166686173686564f4582b74686520717569636b2062726f776e20666f78206a756d7073206f76657220746865206c617a7920646f675840102852ac7b4ce12cf8637b1f225d4d402290701615e84df86798c7d221777e04571122902bdb191192213c5a82ec2d7c55750465488db1709568b9e7f25b420e',
                'a5010102581de0858cf822c956f933ec4a24a4d5a5dc4b475c04d59e02e11686028e6c0327200621582099041ef1c2eaac465b166d3af71dbaecc2efb7621b00588aa4e8100f12253867',
                'the quick brown fox jumps over the lazy dog',
                'stake_test1uzzce7pze9t0jvlvfgj2f4d9m395whqy6k0q9cgkscpgumqjkh3v6',
            ],
            [
                '84582aa201276761646472657373581de1d8dd88150717982e6bde8d563312a710494cdbdf6ce50092547855b8a166686173686564f458224d61696e6e65742061646472657373207468617420636f6e7461696e7320746573745840854d6769cf401f238145492b3216728608d94effae0a652562ffb93579eab42bb444114e9312fd9eacfe8e665b00080ea5f95f4c80c95dfdece40420ae63350f',
                'a40101032720062158208b6bf8762f0dfe573f2d96c5e6db8ecbdcfd6a751f4e235b3c6cc0029c37a0f8',
                'Mainnet address that contains test',
                'stake1u8vdmzq4qutestntm6x4vvcj5ugyjnxmmakw2qyj23u9twq85ersj',
            ],
        ];
        // phpcs:enable
    }

    /** @return array<int, array<int, string>> */
    public static function forTestAuthenticate(): array
    {
        $expected = [
            'stake1uyvfslqkzgrf6syq5r4jg7pqewv8l65phh024lw5r7vk9qgznhyty',
            'stake_test1ur880e7p4ew25hyt2fwc63t72c6msjtf6jrctvg89ggtjyq2szg8x',
            'addr1v9ux8dwy800s5pnq327g9uzh8f2fw98ldytxqaxumh3e8kqumfr6d',
            'stake1ux49kakpy9470fdp02k07dxxynym9yw85j5hrqhszen9jyc2swy42',
            'stake_test1upjkgp6r2ee8e560nsfdpvgnu73k902yfezzk23ttzc0efc6lajge',
            'stake_test1uzzce7pze9t0jvlvfgj2f4d9m395whqy6k0q9cgkscpgumqjkh3v6',
            'stake1u8vdmzq4qutestntm6x4vvcj5ugyjnxmmakw2qyj23u9twq85ersj',
        ];

        return array_map(
            static fn (array $row, string $address): array => array_merge($row, [$address]),
            self::forTestVerify(),
            $expected
        );
    }

    /**
     * @dataProvider forTestVerify
     */
    #[DataProvider('forTestVerify')]
    public function testVerify(string $signature, string $key, string $message, string $address): void
    {
        $this->assertTrue(Verifier::verify($signature, $key, $message, $address));
    }

    /**
     * @dataProvider forTestAuthenticate
     * phpcs:disable Generic.Files.LineLength.TooLong
    */
    #[DataProvider('forTestAuthenticate')]
    public function testAuthenticate(string $signature, string $key, string $message, string $address, string $expected): void
    {
        $this->assertSame($expected, Verifier::authenticate($signature, $key, $message, $address));
    }
}
