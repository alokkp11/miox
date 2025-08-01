<template>
    <div class="min-h-screen bg-gray-100">
      <div class="container mx-auto py-6">
        <!-- Events List -->
        <div class="space-y-2">
          <div v-for="event in events" :key="event.id" 
               class="bg-[#1a1333] text-white rounded-lg shadow-md hover:shadow-lg transition-shadow duration-200">
            <div class="p-4 flex items-center justify-between">
              <!-- Event Info -->
              <div class="flex-1">
                <div class="flex items-center gap-4">
                  <h3 class="text-lg font-semibold">{{ event.name }}</h3>
                  <div class="flex items-center space-x-2 text-sm text-gray-300">
                    <span class="flex items-center">
                      <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                      </svg>
                      {{ event.date }}
                    </span>
                    <span class="flex items-center">
                      <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                      </svg>
                      {{ event.time }}
                    </span>
                    <span class="flex items-center">
                      <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                      </svg>
                      {{ event.venue }}
                    </span>
                  </div>
                </div>
              </div>
              <!-- Stats -->
              <div class="flex items-center space-x-4">
                <div class="flex items-center space-x-2">
                  <span class="flex items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-green-400" viewBox="0 0 20 20" fill="currentColor">
                      <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                    </svg>
                    <span class="ml-1">{{ event.activeListings }}</span>
                  </span>
                  <span class="flex items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400" viewBox="0 0 20 20" fill="currentColor">
                      <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-6-3a2 2 0 11-4 0 2 2 0 014 0zm-2 4a5 5 0 00-4.546 2.916A5.986 5.986 0 0010 16a5.986 5.986 0 004.546-2.084A5 5 0 0010 11z" clip-rule="evenodd" />
                    </svg>
                    <span class="ml-1">{{ event.watchers }}</span>
                  </span>
                </div>
                <button class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700 transition-colors duration-200">
                  Market Insights
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
</template>
  
<script>
  export default {
    name: 'EventsList',
    data() {
      return {
        events: [
          {
            id: 1,
            name: 'Australian Open Tennis 2025 - Monday Day Session',
            date: 'Mon, 13 Jan 2025',
            time: '12:00',
            venue: 'Rod Laver Arena, Melbourne',
            activeListings: 1,
            watchers: 2
          },
          {
            id: 2,
            name: 'Real Sociedad vs Villarreal CF',
            date: 'Mon, 13 Jan 2025',
            time: '21:00',
            venue: 'Estadio Anoeta, Donostia-San Sebastian',
            activeListings: 12,
            watchers: 38
          },
          // Add more events as needed
        ]
      }
    }
  }
  </script>