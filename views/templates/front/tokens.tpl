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

{extends file='customer/page.tpl'}

{block name='page_title'}
    {l s='Saved payment details' mod='multisafepayofficial'}
{/block}

{block name='page_content'}
    {if $tokens === null}
        <p role="alert">{l s='Saved payment details are temporarily unavailable. Please try again later.' mod='multisafepayofficial'}</p>
    {elseif $tokens|count}
        {foreach from=$tokens item=token}
            <div class="card p-3 mb-3">
                <div class="row align-items-center">
                    <dl class="col-sm-4 col-xl-3 mb-xl-0">
                        <dt>{l s='Type' mod='multisafepayofficial'}</dt>
                        <dd class="mb-0">{$token.paymentOptionName|escape:'html':'UTF-8'}</dd>
                    </dl>
                    <dl class="col-sm-4 col-xl-3 mb-xl-0">
                        <dt>{l s='Card number' mod='multisafepayofficial'}</dt>
                        <dd class="mb-0 text-break">{$token.display|escape:'html':'UTF-8'}</dd>
                    </dl>
                    <dl class="col-sm-4 col-xl-3 mb-xl-0">
                        <dt>{l s='Expiry Date' mod='multisafepayofficial'}</dt>
                        <dd class="mb-0">{$token.expiryDate|escape:'html':'UTF-8'}</dd>
                    </dl>
                    <form class="col-xl-3" method="POST" action="{$action|escape:'htmlall':'UTF-8'}">
                        <input type="hidden" name="submitRemoveToken" value="1" />
                        <input type="hidden" name="tokenId" value="{$token.tokenId|escape:'html':'UTF-8'}">
                        <button type="submit" class="btn btn-primary">
                            <i class="material-icons" aria-hidden="true">&#xE888;</i>
                            {l s='Remove' mod='multisafepayofficial'}
                        </button>
                    </form>
                </div>
            </div>
        {/foreach}
    {else}
        <p>{l s='You have not saved any payment details yet.' mod='multisafepayofficial'}</p>
    {/if}
{/block}
