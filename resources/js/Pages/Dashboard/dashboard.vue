<script lang="ts">
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import { Head, Link } from "@inertiajs/vue3";
import { Card, CardContent, CardHeader, CardTitle } from "@/components/ui/card";
import { Separator } from '@/components/ui/separator'
import { Skeleton } from '@/components/ui/skeleton'
import axios from 'axios'
import {
  Table,
  TableBody,
  TableCaption,
  TableCell,
  TableHead,
  TableHeader,
  TableRow,
} from "@/components/ui/table";
import Pagination from "@/Pages/Shared/Pagination.vue";
import { Badge } from "@/components/ui/badge";
import { Button } from "@/components/ui/button";
import {
  Dialog,
  DialogClose,
  DialogContent,
  DialogDescription,
  DialogFooter,
  DialogHeader,
  DialogTitle,
  DialogTrigger,
} from "@/components/ui/dialog";
import Input from "@/components/ui/input/Input.vue";
import { Toaster } from "@/components/ui/toast";
import Listing from "./listing.vue";
import EventSummary from "./EventSummary.vue";
import EventFilter from "./EventFilter.vue";

export default {
  components: {
    Head,
    Link,
    AuthenticatedLayout,
    Card,
    CardContent,
    CardHeader,
    CardTitle,
    Table,
    TableBody,
    TableCaption,
    TableCell,
    TableHead,
    TableHeader,
    TableRow,
    Pagination,
    Badge,
    Button,
    Dialog,
    DialogClose,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
    DialogTrigger,
    Input,
    Toaster,
    Listing, EventSummary,
    EventFilter,
    Separator,
    Skeleton
  },
  props: {
    events: {
      type: Object,
      required: true,
    },
  },
  data() {
    return {
      new_events: this.events,
      event_sections: [],
      activeIndex: null,
      sectionSkeleton: false
    };
  },
  methods: {
    section_redirect(event_id) {
      window.location.href = '/section/' + event_id;
    },
    toggleAccordion(index, event_id) {
      this.sectionSkeleton = true;
      this.activeIndex = this.activeIndex === index ? null : index;
      if (this.activeIndex === index) {
        axios
          .get('event/section/' + event_id)
          .then((response) => {
            if (response.status) {
              this.event_sections = response.data.data;
              this.sectionSkeleton = false;
            }
          })
      }

    }
  },
};
</script>

<template>

  <Head title="Dashboard" />
  <AuthenticatedLayout>
    <Toaster />
    <EventSummary />
    <EventFilter />

    <div class="mt-3">
      <div class="accordion font-medium">
        <div v-for="(item, index) in new_events.data" :key="index" class="accordion-item ">
          <button class="accordion-header" @click="toggleAccordion(index, item.event_id)">
            <div
              class="accordion-search flex max-lg:w-full lg2:flex-nowrap flex-wrap text-bold lg:flex-1 lg2:mr-4 max-lg2:border-b max-lg2:border-white/20">
              <div
                class="lg2:max-w-[22.187rem] lg:max-w-[15.625rem] md:border-r w-full max-w-full items-center px-3 lg:px-4 lg:pb-2.5 pb-1 lg:pt-2.5 pt-2.5 text-sm  border-white/20 text-ellipsis overflow-hidden whitespace-nowrap"
                title="Australian Open Tennis 2025 - Monday Night Session">{{ item.name }}</div>
              <div class="flex flex-wrap flex-auto max-lg:px-3">
                <div
                  class="lg:max-w-fit max-w-fit  flex items-center lg:px-3.5 py-1 lg:py-3 text-xs lg:border-r border-white/20 max-md:mr-5">
                  <span class="flex items-center justify-center min-w-[0.75] fill-white mr-2" tabindex="-1">
                    <svg xmlns="http://www.w3.org/2000/svg" width="10.8" height="12" viewBox="0 0 10.8 12"
                      class="w-[.675rem] h-[.75rem] ">
                      <path id="calendar-today"
                        d="M5.4,6.4h3v3h-3m7.2,2.4H4.2V5.2h8.4m0-3H12V1H10.8V2.2H6V1H4.8V2.2H4.2A1.2,1.2,0,0,0,3,3.4v8.4A1.2,1.2,0,0,0,4.2,13h8.4a1.2,1.2,0,0,0,1.2-1.2V3.4A1.2,1.2,0,0,0,12.6,2.2Z"
                        transform="translate(-3 -1)"></path>
                    </svg>
                  </span>
                  <p>{{ item.formatted_event_date }}</p>
                </div>
                <div
                  class="lg2:max-w-[5.3125rem] lg:max-w-[5.3125rem] max-w-full md:w-full flex items-center lg:justify-center lg:px-3 lg:py-3 py-1 text-xs lg:border-r border-white/20 ">
                  <span class="flex items-center justify-center min-w-[0.75] fill-white mr-2" tabindex="-1"><svg
                      xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 12 12"
                      class="w-[.75rem] h-[.75rem]">
                      <path id="clock-outline"
                        d="M8,12.8A4.8,4.8,0,1,0,3.2,8,4.8,4.8,0,0,0,8,12.8M8,2A6,6,0,1,1,2,8,6,6,0,0,1,8,2m.3,3V8.15l2.7,1.6-.45.738L7.4,8.6V5Z"
                        transform="translate(-2 -2)"></path>
                    </svg></span>
                  <p>19:00</p>
                </div>
                <div
                  class="lg:w-auto w-full flex items-center lg:px-4 lg:pt-3 pt-1 lg:pb-3 pb-3 text-xs lg:border-none lg:border-r border-white/20 ellips-text lg:flex-1 leading-none">
                  <span class="flex items-center justify-center min-w-[0.75] fill-white mr-2" tabindex="-1"><svg
                      class="w-[.7813rem] h-[.7813rem]" xmlns="http://www.w3.org/2000/svg" width="12.5" height="12.5"
                      viewBox="0 0 12.5 12.5">
                      <path
                        d="M8.25,13.25a5,5,0,1,1,5-5,5,5,0,0,1-5,5M8.25,2A6.25,6.25,0,1,0,14.5,8.25,6.25,6.25,0,0,0,8.25,2m0,6.336A.938.938,0,1,1,9.188,7.4a.938.938,0,0,1-.937.938m0-3.313A2.374,2.374,0,0,0,5.875,7.4c0,1.875,2.375,4.063,2.375,4.063S10.625,9.273,10.625,7.4A2.374,2.374,0,0,0,8.25,5.023Z"
                        transform="translate(-2 -2)"></path>
                    </svg></span>
                  <p>{{ item.venue?.name || "" }}</p>
                </div>
              </div>
            </div>
          </button>
          <div v-show="activeIndex === index" class="accordion-content">
            <div v-if="sectionSkeleton" class="py-2">
              <Skeleton class="h-8 py-2 w-ful my-2 bg-slate-200" />
              <Skeleton class="h-8 py-2 w-ful my-2 bg-slate-200" />
            </div>
            <div  v-for="(section, index) in event_sections" :key="index" class="text-sm font-medium my-2 bg-slate-100">
              <div class="flex">
                <div class="px-1.5 py-2  w-full group font-medium whitespace-nowrap min-w-[7.8125rem] pl-[.9375rem]">
                  <span class="text-slate-600" >Category: </span>
                  <span class="text-slate-400"> {{ section.category_name }} </span>  
                </div>
                <div class="px-1.5 py-2  w-full group font-medium whitespace-nowrap min-w-[7.625rem] false">
                  <span class="text-slate-600" >Section: </span>
                  <span class="text-slate-400">{{ section.section_name }} </span> 
                </div>
              </div>
            </div>
            <div v-if="!sectionSkeleton && event_sections.length === 0" class="text-sm font-medium my-2 bg-slate-100">
              <div>No sections found</div>
            </div>
          </div>
        </div>
      </div>
      <Pagination class="mt-6" :links="new_events.links" />

    </div>
  </AuthenticatedLayout>
</template>

<style scoped>
.accordion {
  /* border: 1px solid #ddd; */
  border-radius: 5px;

}

.accordion-item {
  border: 1px solid #ddd;
  border-radius: 5px;
  margin-bottom: 10px;

}

.accordion-header {
  background-color: #18181b;
  width: 100%;
  text-align: left;
  cursor: pointer;
  color: #fff;
  border-radius: 5px;
}

.accordion-content {
  /* padding: 10px; */
  background-color: #fff;
}
</style>