export function getCartProductCounter(successCallback, errorCallback) {
  const formdata = new FormData()
  formdata.append("nonce", wpCredentials.security)
  formdata.append("action", "get_cart_product_counter")

  fetch(wpCredentials.url, {
    method: 'POST',
    body: formdata,
  })
    .then((response) => response.json())
    .then(successCallback)
    .catch(errorCallback)
}

export function updateCartQtyIcon(qty = 0) {
  const qtyContainer = document.querySelector('.cart-counter')
  if (!qtyContainer) return
  qtyContainer.innerHTML = qty
}

export function getAjaxTotalProductInCart(timer = 1000, callback) {
  setTimeout(() => {
    getCartProductCounter(
      ({ success, data }) => {
        if (!success) return
        updateCartQtyIcon(data.total)
        callback && callback()
      },
      error => {
        console.error(error)
      }
    )
  }, timer)
}

