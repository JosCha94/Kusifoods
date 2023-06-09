import { getAjaxTotalProductInCart } from './getCartTotalCounter'

export function handleDeleteProductInCart() {
  const container = document.querySelector('.vi-wcaio-sidebar-cart-products-wrap')
  if (!container) return

  container.addEventListener('click', e => {
    if (e.target.classList.contains('vi_wcaio_cart_icon-rubbish-bin-delete-button')) {
      getAjaxTotalProductInCart(500)
    }
  })
}