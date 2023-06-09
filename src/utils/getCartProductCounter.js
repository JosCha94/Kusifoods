import { getCartProductCounter, updateCartQtyIcon, getAjaxTotalProductInCart } from './getCartTotalCounter'

export function handleAjaxAddtoCartButton() {
  const buttons = document.querySelectorAll('.ajax_add_to_cart')
  buttons.forEach(button => {
    button.addEventListener('click', _ => {
      getAjaxTotalProductInCart(500)
    })
  })
}

