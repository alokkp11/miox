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
    mappingData: {
      type: Object,
      required: true,
    },
    sections: {
      type: Array,
      required: true,
    },
    tixstockEvents: {
      type: Array,
      required: true,
    },
    filters: Object,
  },
  data() {
    return {
      localMappingData: this.mappingData,
      localSections: this.sections,
      form: {
        searchQuery: this.filters.searchQuery,
        selectClub: this.filters.selectClub,
      },
      selectedSection: {},
      mapSectionId: "",
      selectSearch: "",
    };
  },
  watch: {
    form: {
      deep: true,
      handler: throttle(function () {
        this.$inertia.get("/ftn/section/mapping", pickBy(this.form));
      }, 150),
    },
  },
  methods: {
    setSelectedClub(value) {
      this.form.selectClub = value;
    },
    async updateSelectedSection(selectedValue, id) {
      NProgress.start();
      this.selectedSection, id, selectedValue;
      try {
        const response = await axios.post(`/ftn/section/mapping/update`, {
          id,
          ftn_section_id: selectedValue,
        });
        if (response.status === 200) {
          const updatedSection = this.localMappingData.data.find(
            (item) => item.id === id
          );
          if (updatedSection) {
            updatedSection.ftn_event_section = response.data.ftn_section;
          }
          useToast().toast({
            title: "Section Updated",
            description: "The section mapping was successfully updated.",
          });
          NProgress.done();
        }
      } catch (error) {
        console.error("Update error:", error);
        useToast().toast({
          title: "Update Failed",
          description: "Unable to update the section. Please try again.",
          variant: "destructive",
        });
        NProgress.done();
      }
    },
    async deleteSection(id) {
      NProgress.start();
      try {
        const response = await axios.delete(`/ftn/section/mapping/delete/${id}`);
        if (response.status === 200) {
          const updatedSection = this.localMappingData.data.find(
            (item) => item.id === id
          );
          if (updatedSection) {
            updatedSection.ftn_event_section = null;
            useToast().toast({
              title: "Section Unmapped",
              description: `Unmapped section: ${updatedSection.tixstock_event_section.home_club} - ${updatedSection.tixstock_event_section.category} - ${updatedSection.tixstock_event_section.section}`,
            });
            NProgress.done();
          }
        }
      } catch (error) {
        console.error("Delete error:", error);
        useToast().toast({
          title: "Delete Failed",
          description: "Unable to delete section mapping. Please try again.",
          variant: "destructive",
        });
        NProgress.done();
      }
    },
  },
};
</script>

<template>
  <Head title="FTN Sections Mapping" />

  <AuthenticatedLayout>
    <Toaster />

    <div class="mt-3">
      <Card class="w-full">
        <CardHeader>
          <CardTitle>FTN Section Mapping</CardTitle>
          <div class="flex gap-2">
            <v-select
              placeholder="Select Club"
              class="m-3"
              :model-value="form.selectClub"
              @update:model-value="
                (value) => setSelectedClub(value.home_club)
              "
              label="home_club"
              :options="tixstockEvents"
            />
            <Input
              v-model="form.searchQuery"
              variant="md"
              type="text"
              placeholder="Search..."
              class="w-1/3 mt-3 mb-3"
            />
          </div>
        </CardHeader>
        <CardContent>
          <Table class="border rounded-md">
            <TableHeader>
              <TableRow>
                <TableHead>Id</TableHead>
                <TableHead>Tixstock Section</TableHead>
                <TableHead>FTN Section</TableHead>
                <TableHead>Actions</TableHead>
              </TableRow>
            </TableHeader>
            <TableBody>
              <TableRow
                v-for="section in localMappingData.data"
                :key="section.id"
                class="bg-gray-50 odd:bg-white text-muted-foreground hover:text-gray-800 hover:bg-muted/50"
              >
                <TableCell class="p-2">{{ section.id }}</TableCell>
                <TableCell class="p-2 w-1/3">
                  <Card>
                    <CardContent>
                      <div class="pt-2">
                        <p>
                          <strong>Id:</strong>
                          {{ section.tixstock_event_section?.id || "" }}
                        </p>
                        <p>
                          <strong>Event:</strong>
                          {{ section.tixstock_event_section?.home_club || "" }}
                        </p>
                        <p>
                          <strong>Venue:</strong>
                          {{ section.tixstock_event_section?.venue || "" }}
                        </p>
                        <p>
                          <strong>Category:</strong>
                          {{ section.tixstock_event_section?.category || "" }}
                        </p>
                        <p>
                          <strong>Section:</strong>
                          {{ section.tixstock_event_section?.section || "" }}
                        </p>
                      </div>
                    </CardContent>
                  </Card>
                </TableCell>
                <TableCell class="p-2 w-1/3">
                  <Card v-if="section.ftn_event_section">
                    <CardContent>
                      <div class="pt-2">
                        <p><strong>Id:</strong> {{ section.ftn_event_section.id }}</p>
                        <p>
                          <strong>Event:</strong>
                          {{ section.ftn_event_section.event_name }}
                        </p>
                        <p>
                          <strong>Category:</strong>
                          {{ section.ftn_event_section.section }}
                        </p>
                        <p>
                          <strong>Section:</strong> {{ section.ftn_event_section.block }}
                        </p>
                        <Dialog>
                          <DialogTrigger as-child>
                            <badge
                              class="cursor-pointer :hover:bg-red-600"
                              variant="outline"
                              >Delete</badge
                            >
                          </DialogTrigger>
                          <DialogContent class="sm:max-w-md">
                            <DialogHeader>
                              <DialogTitle>Unmap Section</DialogTitle>
                              <DialogDescription>
                                Are you sure you want to unmap this section?
                              </DialogDescription>
                            </DialogHeader>
                            <DialogFooter class="sm:justify-start">
                              <DialogClose as-child>
                                <Button
                                  class="cursor-pointer"
                                  type="button"
                                  variant="destructive"
                                  @click="deleteSection(section.id)"
                                >
                                  Delete
                                </Button>
                              </DialogClose>
                            </DialogFooter>
                          </DialogContent>
                        </Dialog>
                      </div>
                    </CardContent>
                  </Card>
                </TableCell>
                <TableCell class="p-2 w-1/3">
                  <v-select
                    name="section"
                    id="section"
                    placeholder="Select Section"
                    :model-value="selectedSection[section.id]"
                    @update:model-value="
                      (value) => updateSelectedSection(value.id, section.id)
                    "
                    :key="section.id"
                    :options="
                      localSections.filter(
                        (va) => va.home_club === section.tixstock_event_section?.home_club
                      )
                    "
                  >
                  </v-select>
                </TableCell>
              </TableRow>
            </TableBody>
          </Table>
          <Pagination class="mt-6" :links="localMappingData.links" />
        </CardContent>
      </Card>
    </div>
  </AuthenticatedLayout>
</template>
