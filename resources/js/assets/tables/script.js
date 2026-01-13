// Tri
export function sortBy(key) {
  if (sortKey.value === key) sortOrder.value = -sortOrder.value
  else { sortKey.value = key; sortOrder.value = 1 }
}


// Filtrage
export const filteredCitizens = computed(() =>
  hopital.value.filter(c =>
    Object.values(c).some(val =>
      String(val).toLowerCase().includes(searchQuery.value.toLowerCase())
    )
  )
)

// Tri appliqué
export const sortedCitizens = computed(() => {
  if (!sortKey.value) return filteredCitizens.value
  return [...filteredCitizens.value].sort((a, b) => {
    if (a[sortKey.value] < b[sortKey.value]) return -1 * sortOrder.value
    if (a[sortKey.value] > b[sortKey.value]) return 1 * sortOrder.value
    return 0
  })
})

// Pagination
const totalPages = computed(() => Math.ceil(sortedCitizens.value.length / pageSize))
const paginatedCitizens = computed(() => {
  const start = (currentPage.value - 1) * pageSize
  return sortedCitizens.value.slice(start, start + pageSize)
})
function goToPage(page) { currentPage.value = page }
function prevPage() { if (currentPage.value > 1) currentPage.value-- }
function nextPage() { if (currentPage.value < totalPages.value) currentPage.value++ }