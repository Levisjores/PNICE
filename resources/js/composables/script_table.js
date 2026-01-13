    import { ref, computed } from 'vue'
    
    import { useRouter } from 'vue-router'

export function ScriptTables() {
    const showRegions = ref(false);
    const showDepartments = ref(false);
    const showArrondissements = ref(false);
    const hopital = ref([])
    const searchQuery = ref('')
    const sortKey = ref('')
    const sortOrder = ref(1)
    const currentPage = ref(1)
    const pageSize = 5
    const Showntable = ref(false)
    //data from filterdata form
    const route = useRouter();
    const filter_region = ref('');
    const filter_department = ref('');
    const filter_arrondissement = ref('');
    const filter_error = ref('');
// Tri
function sortBy(key) {
  if (sortKey.value === key) sortOrder.value = -sortOrder.value
  else { sortKey.value = key; sortOrder.value = 1 }
}


// Filtrage
const filteredCitizens = computed(() =>
  hopital.value.filter(c =>
    Object.values(c).some(val =>
      String(val).toLowerCase().includes(searchQuery.value.toLowerCase())
    )
  )
)

// Tri appliqué
const sortedCitizens = computed(() => {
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

return {
    showRegions,
    showDepartments,
    showArrondissements,
    goToPage,
    prevPage,
    nextPage,
    totalPages,
    paginatedCitizens,
    //start,
    currentPage,
    sortedCitizens,
    pageSize,
    filteredCitizens,
    sortBy,
    hopital,
    searchQuery,
    sortKey,
    sortOrder,
    Showntable,
    route,
    filter_region,
    filter_department,
    filter_arrondissement,
    filter_error,                                  
};
}