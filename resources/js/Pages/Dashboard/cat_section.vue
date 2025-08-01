<script lang="ts">
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import { Head } from "@inertiajs/vue3";
import axios from "axios";
import NProgress from "nprogress";
import { Card, CardContent, CardHeader, CardTitle } from "@/components/ui/card";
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
import { useToast } from "@/components/ui/toast/use-toast";
import throttle from "lodash/throttle";
import pickBy from "lodash/pickBy";

export default {
  components: {
    Head,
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
  },
  props: {
    cat_sections: {
      type: Object,
      required: true,
    },
  },
  data() {
    return {
      cat_sections: this.cat_sections
    };
  }
  
};
</script>

<template>
  <Head title="Dashboard" />

  <AuthenticatedLayout>
    <Toaster />

    <div class="mt-3">
      <Card class="w-full">
        <CardHeader>
          <CardTitle>Category-Section of Event</CardTitle>
        </CardHeader>
        <CardContent>
          <Table class="border rounded-md">
            <TableHeader>
              <TableRow>
                <TableHead>ID</TableHead>
                <TableHead>Category Name</TableHead>
                <TableHead>Section Name</TableHead>
              </TableRow>
            </TableHeader>
            <TableBody>
              <TableRow v-for="event,index in cat_sections" :key="event.id" class="bg-gray-50 odd:bg-white text-muted-foreground hover:text-gray-800 hover:bg-muted/50" >
                <TableCell class="p-2">{{ event.id }}</TableCell>
                <TableCell class="p-2 border text-sm ">
                  <ul>
                        <li><strong>Category ID:</strong>
                          {{ event.category_id }}
                        </li>
                        <li><strong>Category Name:</strong>
                          {{ event.category_name }}
                        </li>
                        
                   </ul>
                </TableCell>
                <TableCell class="p-2 border text-sm ">
                    <ul>
                        <li>
                          <strong>Section ID:</strong>
                          {{ event.section_id }}
                          <br/><strong>Section Name:</strong>
                          {{ event.section_name }}
                        </li>
                    </ul>
                </TableCell>
              </TableRow>
            </TableBody>
          </Table>
        </CardContent>
      </Card>
    </div>
  </AuthenticatedLayout>
</template>