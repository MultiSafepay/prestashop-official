<?php declare(strict_types=1);
/**
 *
 * DISCLAIMER
 *
 * Do not edit or add to this file if you wish to upgrade the MultiSafepay plugin
 * to newer versions in the future. If you wish to customize the plugin for your
 * needs, please document your changes and make backups before you update.
 *
 * @category    MultiSafepay
 * @package     Connect
 * @author      TechSupport <integration@multisafepay.com>
 * @copyright   Copyright (c) MultiSafepay, Inc. (https://www.multisafepay.com)
 *
 * THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND, EXPRESS OR IMPLIED,
 * INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY, FITNESS FOR A PARTICULAR
 * PURPOSE AND NON-INFRINGEMENT. IN NO EVENT SHALL THE AUTHORS OR COPYRIGHT
 * HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER LIABILITY, WHETHER IN AN
 * ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM, OUT OF OR IN CONNECTION
 * WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN THE SOFTWARE.
 *
 */

namespace MultiSafepay\Tests\Services;

use Exception;
use MultiSafepay\Api\TokenManager;
use MultiSafepay\Api\Tokens\Token;
use MultiSafepay\Exception\ApiException;
use MultiSafepay\Exception\ApiUnavailableException;
use MultiSafepay\PrestaShop\PaymentOptions\Base\BasePaymentOption;
use MultiSafepay\PrestaShop\Services\PaymentOptionService;
use MultiSafepay\Sdk;
use MultiSafepay\PrestaShop\Services\TokenizationService;
use MultiSafepay\Tests\BaseMultiSafepayTest;
use MultisafepayOfficial;
use Psr\Http\Client\ClientExceptionInterface;
use ReflectionClass;
use ReflectionException;
use MultiSafepay\PrestaShop\Services\SdkService;

class TokenizationServiceTest extends BaseMultiSafepayTest
{
    /** @var TokenizationService */
    private $tokenizationService;

    /** @var MultisafepayOfficial */
    private $mockMultisafepay;

    /** @var SdkService */
    private $mockSdkService;

    public function setUp(): void
    {
        parent::setUp();
        $this->mockMultisafepay = $this->getMockBuilder(MultisafepayOfficial::class)->disableOriginalConstructor()->getMock();
        $this->mockSdkService = $this->getMockBuilder(SdkService::class)->disableOriginalConstructor()->getMock();
        $this->tokenizationService = new TokenizationService($this->mockMultisafepay, $this->mockSdkService);
    }

    /**
     * @covers \MultiSafepay\PrestaShop\Services\TokenizationService::createTokenizationSavePaymentDetailsCheckbox
     * @throws Exception
     */
    public function testSaveTokenField(): void
    {
        $this->mockMultisafepay->method('l')->willReturn(
            ''
        );
        $output = $this->tokenizationService->createTokenizationSavePaymentDetailsCheckbox();
        self::assertCount(1, $output);
        self::assertCount(3, $output[0]);
        self::assertEquals('checkbox', $output[0]['type']);
        self::assertEquals('saveToken', $output[0]['name']);
    }

    /**
     * @covers \MultiSafepay\PrestaShop\Services\TokenizationService::formatExpiryDate
     * @throws Exception
     * @throws ReflectionException
     */
    public function testFormatExpiryDate(): void
    {
        // Using reflection to access the private method
        $reflection = new ReflectionClass(get_class($this->tokenizationService));
        $method = $reflection->getMethod('formatExpiryDate');
        $method->setAccessible(true);

        // Verify different formats
        self::assertEquals('12/25', $method->invokeArgs($this->tokenizationService, ['2512']));
        self::assertEquals('--', $method->invokeArgs($this->tokenizationService, [null]));
        self::assertEquals('--', $method->invokeArgs($this->tokenizationService, ['123']));
        self::assertEquals('--', $method->invokeArgs($this->tokenizationService, ['12345']));
    }

    /**
     * @covers \MultiSafepay\PrestaShop\Services\TokenizationService::deleteToken
     * @throws Exception
     * @throws ClientExceptionInterface
     */
    public function testDeleteTokenSuccess(): void
    {
        $mockTokenManager = $this->getMockBuilder('MultiSafepay\Api\TokenManager')
            ->disableOriginalConstructor()
            ->getMock();

        $mockSdk = $this->getMockBuilder('MultiSafepay\Sdk')
            ->disableOriginalConstructor()
            ->getMock();

        // Configure expected behavior
        $this->mockSdkService->expects($this->once())
            ->method('getSdk')
            ->willReturn($mockSdk);

        $mockSdk->expects($this->once())
            ->method('getTokenManager')
            ->willReturn($mockTokenManager);

        $mockTokenManager->expects($this->once())
            ->method('delete')
            ->with('token123', 'customer456')
            ->willReturn(true);

        $result = $this->tokenizationService->deleteToken('customer456', 'token123');

        self::assertTrue($result);
    }

    /**
     * @covers \MultiSafepay\PrestaShop\Services\TokenizationService::deleteToken
     * @throws Exception
     * @throws ClientExceptionInterface
     */
    public function testDeleteTokenFail(): void
    {
        $mockTokenManager = $this->getMockBuilder('MultiSafepay\Api\TokenManager')
            ->disableOriginalConstructor()
            ->getMock();

        $mockSdk = $this->getMockBuilder('MultiSafepay\Sdk')
            ->disableOriginalConstructor()
            ->getMock();

        // Configure expected behavior
        $this->mockSdkService->expects($this->once())
            ->method('getSdk')
            ->willReturn($mockSdk);

        $mockSdk->expects($this->once())
            ->method('getTokenManager')
            ->willReturn($mockTokenManager);

        // Simulate failure with exception
        $mockTokenManager->expects($this->once())
            ->method('delete')
            ->with('token123', 'customer456')
            ->will($this->throwException(new ApiException('API Error')));

        $result = $this->tokenizationService->deleteToken('customer456', 'token123');

        self::assertFalse($result);
    }

    /**
     * @covers \MultiSafepay\PrestaShop\Services\TokenizationService::getTokensByCustomerIdAndGatewayCode
     * @throws Exception
     * @throws ClientExceptionInterface
     */
    public function testGetTokensByCustomerIdAndGatewayCodeSuccess(): void
    {
        $mockTokenManager = $this->getMockBuilder('MultiSafepay\Api\TokenManager')
            ->disableOriginalConstructor()
            ->getMock();

        $mockSdk = $this->getMockBuilder('MultiSafepay\Sdk')
            ->disableOriginalConstructor()
            ->getMock();

        $mockToken = $this->getMockBuilder('MultiSafepay\Api\Tokens\Token')
            ->disableOriginalConstructor()
            ->getMock();

        // Configure expected behavior
        $this->mockSdkService->expects($this->once())
            ->method('getSdk')
            ->willReturn($mockSdk);

        $mockSdk->expects($this->once())
            ->method('getTokenManager')
            ->willReturn($mockTokenManager);

        $mockTokenManager->expects($this->once())
            ->method('getListByGatewayCode')
            ->with('customer123', 'VISA')
            ->willReturn([$mockToken]);

        $result = $this->tokenizationService->getTokensByCustomerIdAndGatewayCode('customer123', 'VISA');

        self::assertIsArray($result);
        self::assertCount(1, $result);
        self::assertInstanceOf('MultiSafepay\Api\Tokens\Token', $result[0]);
    }

    /**
     * @covers \MultiSafepay\PrestaShop\Services\TokenizationService::getTokensByCustomerIdAndGatewayCode
     * @throws Exception
     * @throws ClientExceptionInterface
     */
    public function testGetTokensByCustomerIdAndGatewayCodeEmpty(): void
    {
        $mockTokenManager = $this->getMockBuilder('MultiSafepay\Api\TokenManager')
            ->disableOriginalConstructor()
            ->getMock();

        $mockSdk = $this->getMockBuilder('MultiSafepay\Sdk')
            ->disableOriginalConstructor()
            ->getMock();

        // Configure expected behavior
        $this->mockSdkService->expects($this->once())
            ->method('getSdk')
            ->willReturn($mockSdk);

        $mockSdk->expects($this->once())
            ->method('getTokenManager')
            ->willReturn($mockTokenManager);

        // Simulate no tokens found with an exception
        $mockTokenManager->expects($this->once())
            ->method('getListByGatewayCode')
            ->with('customer123', 'VISA')
            ->will($this->throwException(new ApiException('No tokens found')));

        $result = $this->tokenizationService->getTokensByCustomerIdAndGatewayCode('customer123', 'VISA');

        self::assertIsArray($result);
        self::assertEmpty($result);
    }

    /**
     * @covers \MultiSafepay\PrestaShop\Services\TokenizationService::getTokensByCustomerId
     * @throws Exception
     * @throws ClientExceptionInterface
     */
    public function testGetTokensByCustomerIdSuccess(): void
    {
        $mockTokenManager = $this->getMockBuilder('MultiSafepay\Api\TokenManager')
            ->disableOriginalConstructor()
            ->getMock();

        $mockSdk = $this->getMockBuilder('MultiSafepay\Sdk')
            ->disableOriginalConstructor()
            ->getMock();

        $mockToken = $this->getMockBuilder('MultiSafepay\Api\Tokens\Token')
            ->disableOriginalConstructor()
            ->getMock();

        // Configure expected behavior
        $this->mockSdkService->expects($this->once())
            ->method('getSdk')
            ->willReturn($mockSdk);

        $mockSdk->expects($this->once())
            ->method('getTokenManager')
            ->willReturn($mockTokenManager);

        $mockTokenManager->expects($this->once())
            ->method('getList')
            ->with('customer123')
            ->willReturn([$mockToken]);

        $result = $this->tokenizationService->getTokensByCustomerId('customer123');

        self::assertIsArray($result);
        self::assertCount(1, $result);
        self::assertInstanceOf('MultiSafepay\Api\Tokens\Token', $result[0]);
    }

    /**
     * @covers \MultiSafepay\PrestaShop\Services\TokenizationService::getTokensByCustomerId
     * @throws Exception
     * @throws ClientExceptionInterface
     */
    public function testGetTokensByCustomerIdEmpty(): void
    {
        $mockTokenManager = $this->getMockBuilder('MultiSafepay\Api\TokenManager')
            ->disableOriginalConstructor()
            ->getMock();

        $mockSdk = $this->getMockBuilder('MultiSafepay\Sdk')
            ->disableOriginalConstructor()
            ->getMock();

        // Configure expected behavior
        $this->mockSdkService->expects($this->once())
            ->method('getSdk')
            ->willReturn($mockSdk);

        $mockSdk->expects($this->once())
            ->method('getTokenManager')
            ->willReturn($mockTokenManager);

        // Simulate no tokens found with an exception
        $mockTokenManager->expects($this->once())
            ->method('getList')
            ->with('customer123')
            ->will($this->throwException(new ApiException('No tokens found')));

        $result = $this->tokenizationService->getTokensByCustomerId('customer123');

        self::assertIsArray($result);
        self::assertEmpty($result);
    }

    public function testActiveSavingMethodSkipsCustomerLookup(): void
    {
        $unavailable = $this->createMock(BasePaymentOption::class);
        $unavailable->expects(self::once())->method('allowTokenization')->with(17)->willReturn(false);
        $available = $this->createMock(BasePaymentOption::class);
        $available->expects(self::once())->method('allowTokenization')->with(17)->willReturn(true);
        $options = $this->createMock(PaymentOptionService::class);
        $options->method('getActivePaymentOptions')->willReturn([$unavailable, $available]);
        $this->mockSdkService->expects(self::never())->method('getSdk');

        self::assertTrue($this->tokenizationService->shouldShowAccountLink(17, $options));
    }

    public function testPriorDetailsStayAccessibleWhenSavingIsDisabled(): void
    {
        $option = $this->createMock(BasePaymentOption::class);
        $option->method('allowTokenization')->willReturn(false);
        $options = $this->createMock(PaymentOptionService::class);
        $options->method('getActivePaymentOptions')->willReturn([$option]);
        $this->accountTokenManager()->expects(self::once())->method('getList')
            ->with('17')->willReturn([$this->createMock(Token::class)]);

        self::assertTrue($this->tokenizationService->shouldShowAccountLink(17, $options));
    }

    public function testNoActiveMethodAndNoDetailsHidesLink(): void
    {
        $options = $this->createMock(PaymentOptionService::class);
        $options->method('getActivePaymentOptions')->willReturn([]);
        $this->accountTokenManager()->expects(self::once())->method('getList')
            ->with('19')->willThrowException(new ApiException('No tokens found'));

        self::assertFalse($this->tokenizationService->shouldShowAccountLink(19, $options));
    }

    public function testReuseDetailsPageResultWithoutQueryingAgain(): void
    {
        $options = $this->createMock(PaymentOptionService::class);
        $options->expects(self::once())->method('getActivePaymentOptions')->willReturn([]);
        $this->mockSdkService->expects(self::never())->method('getSdk');

        self::assertTrue($this->tokenizationService->shouldShowAccountLink(17, $options, true));
        self::assertFalse($this->tokenizationService->shouldShowAccountLink(17, $options, false));
    }

    public function testLookupTimeoutDoesNotBreakTheAccount(): void
    {
        $options = $this->createMock(PaymentOptionService::class);
        $options->method('getActivePaymentOptions')->willReturn([]);
        $timeout = new class extends Exception implements ClientExceptionInterface {
        };
        $this->accountTokenManager()->method('getList')->willThrowException($timeout);

        self::assertFalse($this->tokenizationService->shouldShowAccountLink(17, $options));
    }

    public function testUnavailableGatewayDoesNotMeanAnEmptyList(): void
    {
        $this->accountTokenManager()->method('getList')->willThrowException(new ApiUnavailableException());
        $this->expectException(ApiUnavailableException::class);

        $this->tokenizationService->getTokensForCustomerAccount(17);
    }

    public function testMissingSdkHidesLinkAndPreventsRemoval(): void
    {
        $options = $this->createMock(PaymentOptionService::class);
        $options->method('getActivePaymentOptions')->willReturn([]);
        $this->mockSdkService->method('getSdk')->willReturn(null);

        self::assertFalse($this->tokenizationService->shouldShowAccountLink(17, $options));
        self::assertFalse($this->tokenizationService->deleteToken('17', 'old-token'));
    }

    private function accountTokenManager(): TokenManager
    {
        $manager = $this->createMock(TokenManager::class);
        $sdk = $this->createMock(Sdk::class);
        $sdk->method('getTokenManager')->willReturn($manager);
        $this->mockSdkService->method('getSdk')->willReturn($sdk);

        return $manager;
    }
}
