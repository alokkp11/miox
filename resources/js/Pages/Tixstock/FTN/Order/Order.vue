<script setup lang="ts">
    import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
    import { ref, computed,onMounted } from 'vue';
    import { Head } from '@inertiajs/vue3';
    import axios from 'axios';
    import { Card,CardContent,CardDescription,CardFooter,CardHeader,CardTitle } from '@/components/ui/card';
    import { Table,TableBody,TableCaption,TableCell,TableHead,TableHeader,TableRow } from '@/components/ui/table';
    import Pagination from '@/Pages/Shared/Pagination.vue';

    import { Toaster } from '@/components/ui/toast'
    import { useToast } from '@/components/ui/toast/use-toast'
    const { toast } = useToast()

    const props =defineProps({
        orders: Object,
        LtgSummary: Object,
        revenueSummary:Array
    });
    const localOrders = ref({ ...props.orders });


    const hoveredOrder = ref<string | null>(null);
    const pushLoader = ref<boolean>(false);
    const checkLoader = ref<string | null>(null);

    async function fetchTixstockOrderStatus(order_no: string) {
        checkLoader.value = order_no; 
        try {
            const response = await axios.post(`/ftn-tixstock/orders-status/${order_no}`);
            console.log(response.data);

            if (response.data.status) {
                console.log(response.data.order_status);
                
                localOrders.value.map((order: any) => {
                    if (localOrders.value.order_no === order_no) {
                        return {
                            ...order,
                            tixstock_order_status: response.data.Order_status,
                        };
                    }
                    return order;
                });
                toast({
                    title: 'Search Successful',
                    description: 'The order status was successfully fetched.',
                    });
            }
            else if(response.data.status == false) {
                console.log(response.data.message);
                
                toast({
                    title: 'Search Failed',
                    description: 'Unable to fetch data. Please try again.',
                    variant: 'destructive',
                    });
            }
        } catch (error) {
            // Handle API errors
            console.error('Error fetching order status:', error);
        } finally {
            checkLoader.value = null;
        }
    }

</script>

<template>
    <Head title="FTN Orders" />
    <Toaster />
    <AuthenticatedLayout>
        <div class="">
            <Card class="mt-3 w-full">
                <CardHeader>
                    <CardTitle>FTN Orders</CardTitle>
                </CardHeader>
                <CardContent>
                    <CardDescription>Orders</CardDescription>
                    <Table class="border rounded-md ">
                        <TableHeader  class="">
                            <TableRow>
                                <TableHead > Id</TableHead>
                                <TableHead>Order No.</TableHead>
                                <TableHead>Order Status </TableHead>
                                <TableHead>Tixstock Status </TableHead>
                                <TableHead>Fetch </TableHead>
                                <TableHead>Ticket ID </TableHead>
                                <TableHead>Event Name</TableHead>
                                <TableHead>Category </TableHead>
                                <TableHead>Row </TableHead>
                                <TableHead>Venue </TableHead>
                                <TableHead>Price </TableHead>
                                <TableHead>Quantity </TableHead>
                                <TableHead class="text-right"> Amount </TableHead>
                                <TableHead>Push </TableHead>
                            </TableRow>
                        </TableHeader>
                        <TableBody>
                                <TableRow v-for="order,index in localOrders.data" :key="order.order"
                                    :class="order.id != order.id ? 'bg-red-100' : 'bg-gray-50 odd:bg-white text-muted-foreground hover:text-gray-800 hover:bg-muted/50'"
                                >
                                    <TableCell class="p-2 border">{{ order.id}}</TableCell>
                                    <TableCell class="p-2 border text-sm ">{{ order.order_no }}</TableCell>
                                    <TableCell class="p-2 border text-sm ">{{ order.deliver_status}}</TableCell>
                                    <TableCell class="p-2 border text-sm ">{{ order.tixstock_order_status}}</TableCell>
                                    <TableCell class="p-2 border text-sm "  @mouseover="hoveredOrder = order.order_no" @mouseleave="hoveredOrder = null">
                                        <p>{{ order.tixstock_order_status }}</p>
                                        <span v-if="hoveredOrder === order.order_no && !checkLoader" @click="fetchTixstockOrderStatus(order.order_no)"
                                            class="text-xs font-medium me-2 px-2.5 py-0.5 rounded border border-indigo-400 cursor-pointer hover:bg-indigo-100">
                                            <span >Fetch</span>
                                        </span>
                                        <span v-if="checkLoader == order.order_no">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="animate-spin h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 2v2m0 16v2m8.66-12.66-1.41 1.41M4.75 4.75 3.34 6.16m0 11.68 1.41 1.41M18.36 18.36l1.41-1.41M22 12h-2M4 12H2" />
                                                </svg>
                                        </span>
                                    </TableCell>
                                    <TableCell class="p-2 border text-sm ">{{ order.ticket_id}}</TableCell>
                                    <TableCell class="p-2 border text-sm ">{{ order.event_name }}</TableCell>
                                    <TableCell class="p-2 border text-sm ">{{ order.category }}</TableCell>
                                    <TableCell class="p-2 border text-sm ">{{ order.row }}</TableCell>
                                    <TableCell class="p-2 border text-sm ">{{ order.venue }}</TableCell>
                                    <TableCell class="p-2 border text-sm ">{{ order.ticket_price }}</TableCell>
                                    <TableCell class="p-2 border text-sm ">{{ order.qty }}</TableCell>
                                    <TableCell class="p-2 border text-sm ">{{ order.qty * order.ticket_price }}</TableCell>
                                    <TableCell class="p-2 border text-sm ">{{ order.push }}</TableCell>

                                </TableRow>
                            </TableBody>
                    </Table>
                    <pagination class="mt-6" :links="localOrders.links" />

                </CardContent>
            </Card>
        </div>

    </AuthenticatedLayout>
</template>