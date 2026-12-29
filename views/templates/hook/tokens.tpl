{**
 *
 * DISCLAIMER
 *
 * Do not edit or add to this file if you wish to upgrade the MultiSafepay plugin
 * to newer versions in the future. If you wish to customize the plugin for your
 * needs please document your changes and make backups before you update.
 *
 * @author      MultiSafepay <integration@multisafepay.com>
 * @copyright   Copyright (c) MultiSafepay, Inc. (https://www.multisafepay.com)
 * @license     http://www.gnu.org/licenses/gpl-3.0.html
 *
 * THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND, EXPRESS OR IMPLIED,
 * INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY, FITNESS FOR A PARTICULAR
 * PURPOSE AND NON-INFRINGEMENT. IN NO EVENT SHALL THE AUTHORS OR COPYRIGHT
 * HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER LIABILITY, WHETHER IN AN
 * ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM, OUT OF OR IN CONNECTION
 * WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN THE SOFTWARE.
 *
 *}

{if $multisafepayHummingbird}
    {$tokensUrl = $link->getModuleLink('multisafepayofficial', 'tokens')}
    <a class="account-menu__link multisafepay-tokens-link{if $urls.current_url === $tokensUrl} account-menu__link--active{/if}"
       href="{$tokensUrl|escape:'html':'UTF-8'}"{if $urls.current_url === $tokensUrl} aria-current="page"{/if}>
        <i class="account-menu__icon material-icons" aria-hidden="true">&#xE161;</i>
        {l s='Saved payment details' mod='multisafepayofficial'}
    </a>
{else}
    <a class="col-lg-4 col-md-6 col-sm-6 col-xs-12" id="multisafepay-tokens-link" href="{$link->getModuleLink('multisafepayofficial', 'tokens')|escape:'html':'UTF-8'}" title="{l s='Saved payment details' mod='multisafepayofficial'}">
          <span class="link-item">
              <i class="material-icons">&#xE161;</i>
              {l s='Saved payment details' mod='multisafepayofficial'}
          </span>
    </a>
{/if}
