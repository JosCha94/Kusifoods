import cogoToast from 'cogo-toast'
import { getAjaxTotalProductInCart } from './getCartTotalCounter'

export function handleAjaxAddtoCartButton() {
  const buttons = document.querySelectorAll('.ajax_add_to_cart')
  buttons.forEach(button => {
    button.addEventListener('click', _ => {
      getAjaxTotalProductInCart(
        200,
        () => {
          cogoToast.success('Product added to cart', {
            position: 'top-right'
          })
        }
      )
    })
  })
}

