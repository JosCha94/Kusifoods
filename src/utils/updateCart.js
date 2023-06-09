//vi-wcaio-sidebar-cart-bt vi-wcaio-sidebar-cart-bt-update vi-wcaio-disabled button
import { getAjaxTotalProductInCart } from './getCartTotalCounter'

export function handleUpdateCart() {
  const button = document.querySelector('.vi-wcaio-sidebar-cart-bt-update')
  if (!button) return

  button.addEventListener('click', _ => {
    getAjaxTotalProductInCart(500)
  })
}