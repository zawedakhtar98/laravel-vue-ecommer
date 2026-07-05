/**
 *
 * A composable is reusable function that encapsulate stateful logics using composition api.
 * Basicall it is clean way to share logic between component.
 */

import { ref } from 'vue'

export function useCounter() {
  const count = ref(0)

  function increment() {
    count.value++
  }
  return { count, increment }
}
